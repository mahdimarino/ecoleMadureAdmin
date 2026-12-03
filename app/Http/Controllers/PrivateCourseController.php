<?php

namespace App\Http\Controllers;

use App\PrivateCourse;
use App\PrivateCourseSession;
use App\PrivateCoursePayment;
use App\Models\StudentRecord;
use App\User;
use App\Helpers\Qs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrivateCourseController extends Controller
{
    private function isAdmin()
    {
        return in_array(Auth::user()->user_type, [
            'admin',
            'super_admin'
        ]);
    }

    private function canManageCourses()
    {
        return in_array(Auth::user()->user_type, [
            'admin',
            'super_admin',
            'accountant'
        ]);
    }

    private function isTeacher()
    {
        return Auth::user()->user_type === 'teacher';
    }

    private function canManageLessons()
    {
        return $this->canManageCourses() || $this->isTeacher();
    }

    private function authorizeCourse($course)
    {
        $user = Auth::user();

        if ($this->canManageCourses()) {
            return;
        }

        if (
            $this->isTeacher() &&
            $course->teacher_id == $user->id
        ) {
            return;
        }

        if (
            $user->user_type === 'student' &&
            $course->student_id == $user->id
        ) {
            return;
        }

        if (
            $user->user_type === 'parent' &&
            Qs::userIsMyChild($course->student_id, $user->id)
        ) {
            return;
        }

        abort(403);
    }

    public function index()
    {
        $user = Auth::user();

        $query = PrivateCourse::with([
            'student',
            'teacher'
        ]);

        if ($this->canManageCourses()) {
            // Admin and accountant see all courses.
        } elseif ($this->isTeacher()) {
            $query->where('teacher_id', $user->id);
        } elseif ($user->user_type === 'student') {
            $query->where('student_id', $user->id);
        } elseif ($user->user_type === 'parent') {
            $childrenIds = StudentRecord::where(
                'my_parent_id',
                $user->id
            )->pluck('user_id');

            $query->whereIn('student_id', $childrenIds);
        } else {
            abort(403);
        }

        $courses = $query->latest()->paginate(20);

        return view('private_courses.index', compact('courses'));
    }

    public function create()
    {
        abort_unless($this->canManageCourses(), 403);

        $students = User::where('user_type', 'student')
            ->orderBy('name')
            ->get();

        $teachers = User::where('user_type', 'teacher')
            ->orderBy('name')
            ->get();

        return view('private_courses.create', compact(
            'students',
            'teachers'
        ));
    }

    public function store(Request $request)
    {
        abort_unless($this->canManageCourses(), 403);

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'teacher_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pricing_type' => 'required|in:fixed,hourly',
            'total_price' => 'required_if:pricing_type,fixed|nullable|numeric|min:0',
            'hourly_rate' => 'required_if:pricing_type,hourly|nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'remarks' => 'nullable|string',
        ]);

        abort_unless(
            User::where('id', $request->student_id)
                ->where('user_type', 'student')->exists(),
            422
        );

        abort_unless(
            User::where('id', $request->teacher_id)
                ->where('user_type', 'teacher')->exists(),
            422
        );

        PrivateCourse::create([
            'student_id' => $request->student_id,
            'teacher_id' => $request->teacher_id,
            'subject' => $request->subject,
            'description' => $request->description,
            'pricing_type' => $request->pricing_type,
            'total_price' => $request->pricing_type === 'fixed'
                ? $request->total_price : null,
            'hourly_rate' => $request->pricing_type === 'hourly'
                ? $request->hourly_rate : null,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'remarks' => $request->remarks,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('private-courses.index')
            ->with('flash_success', 'Cours particulier créé avec succès.');
    }

    public function show($privateCourseId)
    {
        $course = PrivateCourse::with([
            'student',
            'teacher',
            'sessions.teacher',
            'payments.recorder'
        ])->findOrFail($privateCourseId);

        $this->authorizeCourse($course);

        return view('private_courses.show', compact('course'));
    }

    public function storeSession(Request $request, $privateCourseId)
    {
        $course = PrivateCourse::findOrFail($privateCourseId);

        $this->authorizeCourse($course);

        abort_unless($this->canManageLessons(), 403);

        if ($this->isTeacher()) {
            abort_unless($course->teacher_id == Auth::id(), 403);
        }

        $request->validate([
            'session_date' => 'required|date',
            'duration_minutes' => 'required|integer|min:1|max:1440',
            'course_type' => 'required|in:online,in_person',
            'remarks' => 'nullable|string',
        ]);

        PrivateCourseSession::create([
            'private_course_id' => $course->id,
            'session_date' => $request->session_date,
            'duration_minutes' => $request->duration_minutes,
            'teacher_id' => $course->teacher_id,
            'status' => 'scheduled',
            'course_type' => $request->course_type,
            'remarks' => $request->remarks,
        ]);

        return back()->with(
            'flash_success',
            'Séance ajoutée avec succès.'
        );
    }

    public function updateSession(Request $request, $sessionId)
    {
        $session = PrivateCourseSession::with('course')
            ->findOrFail($sessionId);

        $course = $session->course;

        $this->authorizeCourse($course);

        abort_unless($this->canManageLessons(), 403);

        if ($this->isTeacher()) {
            abort_unless($course->teacher_id == Auth::id(), 403);
        }

        $request->validate([
            'status' => 'required|in:scheduled,completed,cancelled',
            'remarks' => 'nullable|string',
        ]);

        $session->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return back()->with(
            'flash_success',
            'Séance mise à jour avec succès.'
        );
    }

    public function storePayment(Request $request, $privateCourseId)
    {
        abort_unless($this->canManageCourses(), 403);

        $course = PrivateCourse::findOrFail($privateCourseId);

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'paid_at' => 'required|date',
            'payment_method' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        PrivateCoursePayment::create([
            'private_course_id' => $course->id,
            'amount' => $request->amount,
            'paid_at' => $request->paid_at,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
            'recorded_by' => Auth::id(),
        ]);

        return back()->with(
            'flash_success',
            'Paiement enregistré avec succès.'
        );
    }

    public function destroy($privateCourseId)
    {
        abort_unless($this->canManageCourses(), 403);

        $course = PrivateCourse::findOrFail($privateCourseId);
        $course->delete();

        return redirect()
            ->route('private-courses.index')
            ->with('flash_success', 'Cours particulier supprimé avec succès.');
    }
}
