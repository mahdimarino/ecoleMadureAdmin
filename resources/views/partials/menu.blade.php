<div class="sidebar sidebar-dark sidebar-main sidebar-expand-md">

    <!-- Sidebar mobile toggler -->
    <div class="sidebar-mobile-toggler text-center">
        <a href="#" class="sidebar-mobile-main-toggle">
            <i class="icon-arrow-left8"></i>
        </a>
        Navigation
        <a href="#" class="sidebar-mobile-expand">
            <i class="icon-screen-full"></i>
            <i class="icon-screen-normal"></i>
        </a>
    </div>
    <!-- /sidebar mobile toggler -->

    <!-- Sidebar content -->
    <div 
    {{-- style="background-color: #AC5F95;" --}}
     class="sidebar-content">

        <!-- User menu -->
        <div class="sidebar-user">
            <div class="card-body">
                <div class="media">
                    <div class="mr-3">
                        <a href="{{ route('my_account') }}"><img src="{{ Auth::user()->photo }}" width="38"
                                height="38" class="rounded-circle" alt="photo"></a>
                    </div>

                    <div class="media-body">
                        <div class="media-title font-weight-semibold">{{ Auth::user()->name }}</div>
                        <div class="font-size-xs opacity-50">
                            <i class="icon-user font-size-sm"></i>
                            &nbsp;{{ ucwords(str_replace('_', ' ', Auth::user()->user_type)) }}
                        </div>
                    </div>

                    <div class="ml-3 align-self-center">
                        <a href="{{ route('my_account') }}" class="text-white"><i class="icon-cog3"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- /user menu -->

        <!-- Main navigation -->
        <div class="card card-sidebar-mobile">
            <ul class="nav nav-sidebar" data-nav-type="accordion">

                <!-- Main -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                        <i class="icon-home4"></i>
                        <span>Tableau de bord</span>
                    </a>
                </li>

                {{-- Academics --}}
                @if (Qs::userIsAcademic())
                    <li
                        class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['tt.index', 'ttr.edit', 'ttr.show', 'ttr.manage', 'timetables.import']) ? 'nav-item-expanded nav-item-open' : '' }} ">
                        <a href="#" class="nav-link"><i class="icon-graduation2"></i> <span> Académique</span></a>

                        <ul class="nav nav-group-sub" data-submenu-title="Gérer l'académique">

                            {{-- Timetables --}}
                            <li class="nav-item"><a href="{{ route('tt.index') }}"
                                    class="nav-link {{ in_array(Route::currentRouteName(), ['tt.index']) ? 'active' : '' }}">Emplois
                                    du temps</a></li>

                            {{-- Import Schedule (teacher + admin only) --}}
                            @if (Qs::userIsTeamSA())
                                <li class="nav-item"><a href="{{ route('timetables.import') }}"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['timetables.import']) ? 'active' : '' }}">Importer
                                        un emploi du temps</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- Administrative --}}
                @if (Qs::userIsAdministrative())
                    {{-- <li
                        class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['payments.index', 'payments.create', 'payments.invoice', 'payments.receipts', 'payments.edit', 'payments.manage', 'payments.show']) ? 'nav-item-expanded nav-item-open' : '' }} ">
                        <a href="#" class="nav-link"><i class="icon-office"></i> <span> Administratif</span></a>

                        <ul class="nav nav-group-sub" data-submenu-title="Administratif">

                           
                            @if (Qs::userIsTeamAccount())
                                <li
                                    class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['payments.index', 'payments.create', 'payments.edit', 'payments.manage', 'payments.show', 'payments.invoice']) ? 'nav-item-expanded' : '' }}">

                                    <a href="#"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['payments.index', 'payments.edit', 'payments.create', 'payments.manage', 'payments.show', 'payments.invoice']) ? 'active' : '' }}">Paiements</a>

                                    <ul class="nav nav-group-sub">
                                        <li class="nav-item"><a href="{{ route('payments.create') }}"
                                                class="nav-link {{ Route::is('payments.create') ? 'active' : '' }}">Créer
                                                un paiement</a></li>
                                        <li class="nav-item"><a href="{{ route('payments.index') }}"
                                                class="nav-link {{ in_array(Route::currentRouteName(), ['payments.index', 'payments.edit', 'payments.show']) ? 'active' : '' }}">Gérer
                                                les paiements</a></li>
                                        <li class="nav-item"><a href="{{ route('payments.manage') }}"
                                                class="nav-link {{ in_array(Route::currentRouteName(), ['payments.manage', 'payments.invoice', 'payments.receipts']) ? 'active' : '' }}">Paiements
                                                des étudiants</a></li>

                                    </ul>

                                </li>
                            @endif
                        </ul>
                    </li> --}}
                    {{-- Student Applications --}}
                    {{-- <li class="nav-item">
                        <a href="{{ route('student-applications.index') }}"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['student-applications.index', 'student-applications.show'])
                                ? 'active'
                                : '' }}">

                            <i class="icon-file-text2"></i>
                            <span>Demandes d'inscription</span>
                        </a>
                    </li> --}}

                    {{-- Manage News --}}
                    <li
                        class="nav-item nav-item-submenu
    {{ in_array(Route::currentRouteName(), [
        'admin.news.index',
        'admin.news.create',
        'admin.news.edit',
        'admin.news.show',
    ])
        ? 'nav-item-expanded nav-item-open'
        : '' }}">

                        <a href="#"
                            class="nav-link
       {{ in_array(Route::currentRouteName(), [
           'admin.news.index',
           'admin.news.create',
           'admin.news.edit',
           'admin.news.show',
       ])
           ? 'active'
           : '' }}">

                            <i class="icon-newspaper"></i>
                            <span>Articles</span>
                        </a>

                        <ul class="nav nav-group-sub">

                            {{-- News List --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.news.index') }}"
                                    class="nav-link
               {{ in_array(Route::currentRouteName(), ['admin.news.index', 'admin.news.edit', 'admin.news.show'])
                   ? 'active'
                   : '' }}">
                                    Liste des articles
                                </a>
                            </li>

                            {{-- Create News --}}
                            <li class="nav-item">
                                <a href="{{ route('admin.news.create') }}"
                                    class="nav-link {{ Route::is('admin.news.create') ? 'active' : '' }}">
                                    Ajouter une actualité
                                </a>
                            </li>

                        </ul>
                    </li>
                @endif

                {{-- Manage Students --}}
                @if (Qs::userIsTeamSAT())
                    <li
                        class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['students.create', 'students.list', 'students.edit', 'students.show', 'students.promotion', 'students.promotion_manage', 'students.graduated']) ? 'nav-item-expanded nav-item-open' : '' }} ">
                        <a href="#" class="nav-link"><i class="icon-users"></i> <span> Étudiants</span></a>

                        <ul class="nav nav-group-sub" data-submenu-title="Gérer les étudiants">
                            {{-- Admit Student --}}
                            @if (Qs::userIsTeamSA())
                                <li class="nav-item">
                                    <a href="{{ route('students.create') }}"
                                        class="nav-link {{ Route::is('students.create') ? 'active' : '' }}">Admettre
                                        un étudiant</a>
                                </li>
                            @endif

                            {{-- Student Information --}}
                            <li
                                class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['students.list', 'students.edit', 'students.show']) ? 'nav-item-expanded' : '' }}">
                                <a href="#"
                                    class="nav-link {{ in_array(Route::currentRouteName(), ['students.list', 'students.edit', 'students.show']) ? 'active' : '' }}">Informations
                                    étudiants</a>
                                <ul class="nav nav-group-sub">
                                    @foreach (App\Models\MyClass::orderBy('name')->get() as $c)
                                        <li class="nav-item"><a href="{{ route('students.list', $c->id) }}"
                                                class="nav-link ">{{ $c->name }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                            <li class="nav-item">
    <a href="{{ route('students.all') }}"
       class="nav-link {{ Route::is('students.all') ? 'active' : '' }}">
        Tous les étudiants
    </a>
</li>

                            {{-- @if (Qs::userIsTeamSA())
                               
                                <li
                                    class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['students.promotion', 'students.promotion_manage']) ? 'nav-item-expanded' : '' }}">
                                    <a href="#"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['students.promotion', 'students.promotion_manage']) ? 'active' : '' }}">Promotion
                                        des étudiants</a>
                                    <ul class="nav nav-group-sub">
                                        <li class="nav-item"><a href="{{ route('students.promotion') }}"
                                                class="nav-link {{ in_array(Route::currentRouteName(), ['students.promotion']) ? 'active' : '' }}">Promouvoir
                                                des étudiants</a></li>
                                        <li class="nav-item"><a href="{{ route('students.promotion_manage') }}"
                                                class="nav-link {{ in_array(Route::currentRouteName(), ['students.promotion_manage']) ? 'active' : '' }}">Gérer
                                                les promotions</a></li>
                                    </ul>

                                </li>

                               
                                <li class="nav-item"><a href="{{ route('students.graduated') }}"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['students.graduated']) ? 'active' : '' }}">Étudiants
                                        diplômés</a></li>
                            @endif --}}

                        </ul>
                    </li>
                @endif

                                {{-- End Exam --}}

                {{-- Course Materials --}}
              {{-- Course Materials --}}

@if (Qs::userIsTeamSA())
    {{-- Admin / Super Admin --}}
    <li class="nav-item">
        <a href="{{ route('teacher.course_materials') }}"
            class="nav-link {{ in_array(Route::currentRouteName(), [
                'teacher.course_materials',
                'teacher.course_materials.create',
                'teacher.course_materials.edit'
            ]) ? 'active' : '' }}">

            <i class="icon-book"></i>
            <span>Supports de cours</span>
        </a>
    </li>

@elseif (Qs::userIsTeacher())
    {{-- Teacher --}}
    <li class="nav-item">
        <a href="{{ route('teacher.course_materials') }}"
            class="nav-link {{ in_array(Route::currentRouteName(), [
                'teacher.course_materials',
                'teacher.course_materials.create',
                'teacher.course_materials.edit'
            ]) ? 'active' : '' }}">

            <i class="icon-book"></i>
            <span>Supports de cours</span>
        </a>
    </li>

@elseif (Qs::userIsStudent())
    {{-- Student --}}
    <li class="nav-item">
        <a href="{{ route('course_materials') }}"
            class="nav-link {{ Route::is('course_materials') ? 'active' : '' }}">

            <i class="icon-book"></i>
            <span>Supports de cours</span>
        </a>
    </li>

@elseif (Qs::userIsParent())
    {{-- Parent --}}
    <li class="nav-item">
        <a href="{{ route('parent.course_materials') }}"
            class="nav-link {{ Route::is('parent.course_materials') ? 'active' : '' }}">

            <i class="icon-book"></i>
            <span>Supports de cours</span>
        </a>
    </li>
@endif

                @include('pages.' . Qs::getUserType() . '.menu')

                {{-- Manage Account --}}

                @if (Qs::userIsTeamSA())

                
                    {{-- Manage Users --}}
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['users.index', 'users.show', 'users.edit']) ? 'active' : '' }}"><i
                                class="icon-users4"></i> <span> Utilisateurs</span></a>
                    </li>

                    {{-- Manage Classes --}}
                    <li class="nav-item">
                        <a href="{{ route('classes.index') }}"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['classes.index', 'classes.edit']) ? 'active' : '' }}"><i
                                class="icon-windows2"></i> <span> Classes</span></a>
                    </li>

                    <li class="nav-item">
    <a
        href="{{ route('attendance.index') }}"
        class="nav-link {{ Route::currentRouteName() == 'attendance.index' ? 'active' : '' }}"
    >
        <i class="icon-calendar5"></i>

        <span>
            Student Attendance
        </span>
    </a>
</li>

                    {{-- Manage Dorms --}}
                    {{-- <li class="nav-item">
                        <a href="{{ route('dorms.index') }}"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['dorms.index', 'dorms.edit']) ? 'active' : '' }}"><i
                                class="icon-home9"></i> <span> Dormitories</span></a>
                    </li> --}}

                    {{-- Manage Sections --}}
                    {{-- <li class="nav-item">
                        <a href="{{ route('sections.index') }}"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['sections.index', 'sections.edit']) ? 'active' : '' }}"><i
                                class="icon-fence"></i> <span>Sections</span></a>
                    </li> --}}

                    {{-- Manage Subjects --}}
                    <li class="nav-item">
                        <a href="{{ route('subjects.index') }}"
                            class="nav-link {{ in_array(Route::currentRouteName(), ['subjects.index', 'subjects.edit']) ? 'active' : '' }}"><i
                                class="icon-pin"></i> <span>Matières</span></a>
                    </li>
                @endif

                {{-- Exam --}}
               {{-- @if (Qs::userIsTeamSA())
                    <li
                        class="nav-item nav-item-submenu {{ in_array(Route::currentRouteName(), ['exams.index', 'exams.edit', 'grades.index', 'grades.edit', 'marks.index', 'marks.manage', 'marks.bulk', 'marks.tabulation', 'marks.show', 'marks.batch_fix']) ? 'nav-item-expanded nav-item-open' : '' }} ">
                        <a href="#" class="nav-link"><i class="icon-books"></i> <span> Examens</span></a> --}}

                        {{-- <ul class="nav nav-group-sub" data-submenu-title="Gérer les examens">
                            @if (Qs::userIsTeamSA()) --}}
                                {{-- Exam list --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('exams.index') }}"
                                        class="nav-link {{ Route::is('exams.index') ? 'active' : '' }}">Liste des
                                        examens</a>
                                </li> --}}

                                {{-- Grades list --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('grades.index') }}"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['grades.index', 'grades.edit']) ? 'active' : '' }}">Notes
                                        / Appréciations</a>
                                </li> --}}

                                {{-- Tabulation Sheet --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('marks.tabulation') }}"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['marks.tabulation']) ? 'active' : '' }}">Feuille
                                        de tabulation</a>
                                </li> --}}

                                {{-- Marks Batch Fix --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('marks.batch_fix') }}"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['marks.batch_fix']) ? 'active' : '' }}">Correction
                                        par lot</a>
                                </li> --}}
                            {{-- @endif --}}

                            {{-- @if (Qs::userIsTeamSAT()) --}}
                                {{-- Marks Manage --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('marks.index') }}"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['marks.index']) ? 'active' : '' }}">Notes</a>
                                </li> --}}

                                {{-- Marksheet --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('marks.bulk') }}"
                                        class="nav-link {{ in_array(Route::currentRouteName(), ['marks.bulk', 'marks.show']) ? 'active' : '' }}">Bulletin
                                        scolaire</a>
                                </li> --}}
                            {{-- @endif --}}
{{-- 
                        </ul>
                    </li>
                @endif --}}


                {{-- End Exam --}}

                {{-- @include('pages.' . Qs::getUserType() . '.menu') --}}

                {{-- Manage Account --}}
                {{-- Student Attendance --}}


{{-- Private Courses --}}
{{-- @if(in_array(Qs::getUserType(), [
    'admin',
    'super_admin',
    'accountant',
    'teacher',
    'student',
    'parent'
])) --}}

    {{-- <li class="nav-item">
        <a
            href="{{ route('private-courses.index') }}"
            class="nav-link {{ Route::is('private-courses.*') ? 'active' : '' }}"
        >
            <i class="icon-book"></i>
            <span>Cours particuliers</span>
        </a>
    </li> --}}

{{-- @endif --}}


                {{-- Teachers Discussion --}}
{{-- School Communication --}}


{{-- @if(
    Qs::userIsTeamSAT() ||
    in_array(Qs::getUserType(), ['student', 'parent'])
) --}}

    {{-- <li class="nav-item">

        <a
            href="{{ route('discussion.index') }}"
            class="nav-link {{ Route::is('discussion.*') ? 'active' : '' }}"
        >

            <i class="icon-bubbles4"></i>

            <span>Communication scolaire</span>

        </a>

    </li> --}}

{{-- @endif --}}

                <li class="nav-item">
                    <a href="{{ route('my_account') }}"
                        class="nav-link {{ in_array(Route::currentRouteName(), ['my_account']) ? 'active' : '' }}"><i
                            class="icon-user"></i> <span>Mon compte</span></a>
                </li>

            </ul>
        </div>
    </div>
</div>