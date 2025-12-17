<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" href="#" id="sidebarCollapseBtn" role="button">
                <i class="fas fa-bars" style="color: #2eaf23;"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('admin.dashboard') }}" class="nav-link" style="color: #000000;">
                <i class="fas fa-home mr-1" style="color: #2eaf23;"></i> Home
            </a>
        </li>
    </ul>
    <!-- Add this in your <head> section -->

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Chat Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" href="#" id="chatDropdownIcon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="far fa-comments"></i>
            </a>
        
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" 
                 aria-labelledby="chatDropdownIcon" 
                 style="max-height: 400px; overflow: hidden; flex-direction: column;">
        
                <!-- header -->
                <span class="dropdown-header">Recent Chats</span>
                <div class="dropdown-divider"></div>
        
                <!-- scrollable list -->
                <div style="overflow-y: auto; max-height: 300px;">
                    @php
                        use App\Models\Message;
                        use App\Models\AppUser;
                    
                        // Last 3 messages (from users only)
                        $recentChats = Message::with(['sender','receiver'])
                            ->whereNotNull('delivered_at')
                            ->orderByDesc('delivered_at')
                            ->take(3)
                            ->get();
                    @endphp
                    
                    @foreach($recentChats as $chat)
                    @php
                        if($chat->sender_id == 0){
                            // Admin
                            $chatUser = \App\Models\User::find(1); // Admin user
                            $chatUserName = $chatUser->name ?? 'Admin';
                            $chatUserImage = $chatUser && $chatUser->profile_image ? asset($chatUser->profile_image) : asset('default-avatar.png');
                        } else {
                            // Regular AppUser
                            $chatUser = $chat->sender;
                            $chatUserName = $chatUser->name ?? 'Unknown';
                            $chatUserImage = $chatUser && $chatUser->profile_image ? asset($chatUser->profile_image) : asset('default-avatar.png');
                        }

                        // Determine last message text
                        $lastMsgText = '';
                        if ($chat->file_path) {
                            if (str_starts_with($chat->file_type, 'image')) {
                                $lastMsgText = '📷 Photo';
                            } elseif ($chat->file_type === 'application/pdf') {
                                $lastMsgText = '📄 PDF';
                            } else {
                                $lastMsgText = '📂 File';
                            }
                        } elseif ($chat->message) {
                            $lastMsgText = $chat->message;
                        }
                    @endphp

                    <a href="{{ route('admin.chats.index') }}" 
                    class="dropdown-item d-flex align-items-center" 
                    style="padding: 0.5rem 1rem;">

                        <div class="mr-3" style="flex-shrink:0;">
                            <img src="{{ $chatUserImage }}" 
                                alt="Profile" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;">
                        </div>

                        <div class="flex-grow-1">
                            <div style="font-weight: 500;">{{ $chatUserName }}</div>
                            <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px;">
                                {{ $lastMsgText }}
                            </div>
                            <div class="text-muted" style="font-size: 0.85rem;">
                                <i class="far fa-clock"></i> {{ $chat->delivered_at ? $chat->delivered_at->diffForHumans() : '' }}
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-divider"></div>
                @endforeach


                </div>
        
                
                <a href="{{ route('admin.chats.index') }}" 
                   class="dropdown-item dropdown-footer" 
                   style="position: sticky; bottom: 0; background: #f8f9fa; text-align: center; border-top: 1px solid #ddd;">
                    See All Chats
                </a>
            </div>
        </li>

        
        <li class="nav-item dropdown">
            <a class="nav-link position-relative" href="#" id="notificationDropdownIcon" onclick="updateNotification()" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="far fa-bell"></i>
            
                @php
                    $unreadCount = \App\Models\AdminNotification::where('status', 'unread')->count();
                @endphp
            
                @if($unreadCount > 0)
                    <span id="notification-badge" class="notification-badge" style="font-weight: bold;color: red;">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>
            <style>
            .notification-badge {
                position: absolute;
                top: 0px;
                right: -3px;
                display: flex;
                justify-content: center;
                align-items: center;
                min-width: 18px;
                height: 18px;
                padding: 0 5px;
                font-size: 12px;
                font-weight: bold;
                color: red;
                background-color: white;
                border-radius: 50%;
                border: 1px solid red;
                box-shadow: 0 0 2px rgba(0,0,0,0.2);
                white-space: nowrap;
            }
            </style>
        
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" 
                 aria-labelledby="notificationDropdown" 
                 style="max-height: 400px; overflow: hidden; flex-direction: column;">
        
                <!-- header -->
                <span class="dropdown-header">
                    {{ \App\Models\AdminNotification::where('status', 'unread')->count() }} Notifications
                </span>
                <div class="dropdown-divider"></div>
        
                <!-- scrollable list -->
                <div style="overflow-y: auto; max-height: 300px;">
                    @foreach(\App\Models\AdminNotification::latest()->where('status','unread')->get() as $note)
                        <a href="{{ $note->link }}" 
                           class="dropdown-item notification-link d-flex align-items-center {{ $note->status == 'unread' ? 'font-weight-bold' : '' }}" 
                           data-id="{{ $note->id }}" style="padding: 0.5rem 1rem;">
                           
                            <!-- Profile Image -->
                            <div class="mr-3" style="flex-shrink:0;">
                                <img src="{{ $note->users_data ? asset($note->users_data->profile_image) : asset('default-avatar.png') }}" 
                                     alt="Profile" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;">
                            </div>
                
                            <!-- Text content -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div style="font-weight: 500;">By {{ $note->users_data ? $note->users_data->name : 'Admin' }}</div>
                                    <!-- Star / priority indicator -->
                                    <div>
                                        <i class="fas fa-star text-warning"></i>
                                    </div>
                                </div>
                                <div style="font-weight: 300;">{{ $note->title }}</div>
                                <div class="text-muted" style="font-size: 0.85rem;">
                                    <i class="far fa-clock"></i> {{ $note->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-divider"></div>
                    @endforeach
                </div>

        
                <!-- fixed footer -->
                <a href="{{ route('notifications.index') }}" 
                   class="dropdown-item dropdown-footer" 
                   style="position: sticky; bottom: 0; background: #f8f9fa; text-align: center; border-top: 1px solid #ddd;">
                    See All Notifications
                </a>
            </div>
        </li>

        
        <!-- Expand/Compress Toggle Icon -->
        <li class="nav-item">
            <a class="nav-link" href="#" id="fullscreenToggle" title="Expand">
                <i class="fas fa-expand" id="fullscreenIcon"></i>
            </a>
        </li>
        <!-- Profile Dropdown -->
        <li class="nav-item dropdown">
            @php
                $profileImage = Auth::check() && Auth::user()->profile_image
                    ? asset(Auth::user()->profile_image)
                    : asset('admin/imge/logo.png');
            @endphp

            <a class="nav-link dropdown-toggle profile-toggle" href="#" id="profileDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img src="{{ $profileImage }}" alt="Profile" class="profile-img-square">
                <!-- <span class="profile-arrow"><i class="fas fa-caret-down"></i></span> -->
            </a>

            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="profileDropdown" style="border-top: 3px solid #2eaf23;">
                <a class="dropdown-item" href="{{ route('profile.edit') }}" style="color: #000000;">
                    <i class="fas fa-user mr-2" style="color: #2eaf23;"></i> Profile
                </a>
                <a class="dropdown-item" href="{{ route('change-password.index') }}" style="color: #000000;">
                    <i class="fas fa-key mr-2" style="color: #2eaf23;"></i> Change Password
                </a>
                <a class="dropdown-item" href="{{ route('site-settings.edit') }}" style="color: #000000;">
                    <i class="fas fa-cog mr-2" style="color: #2eaf23;"></i> Settings & Privacy
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item"  onclick="confirmLogout()" style="color: #000000;">
                    <i class="fas fa-sign-out-alt mr-2" style="color: #2eaf23;"></i> Log out
                </a>
            </div>
        </li>
    </ul>
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out from the admin panel!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff0018a3',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, log out',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to GET logout route
                    window.location.href = "{{ route('admin.logout') }}";
                }
            });
        }
    </script>
    <style>
        .swal2-styled.swal2-confirm {
            border: 0;
            border-radius: .25em;
            background: initial;
            background-color: #ff0018a3;
            color: #fff;
            font-size: 1em;
        }
    </style>
    <script>
         function updateNotification() {
            
            // Collect all unread notification IDs (if you have data-id on them)
            // let ids = [];
            // $('.dropdown-menu .notification-item.unread').each(function() {
            //     ids.push(this.dataset.id);
            // });
            // console.log(ids);
            // if(ids.length > 0){
                $.ajax({
                    url: "{{ route('admin.notifications.markAllRead') }}",
                    type: 'POST',
                    data: {
                        // ids: ids,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response){
                        if(response.success){
                            // Set badge to zero
                            $('#notification-badge').text('0');
                            // Optionally remove unread class
                            $('.notification-item').removeClass('unread');
                            
                            let badge = document.getElementById('notification-badge');
                            if (badge) {
                                badge.remove(); // remove the badge from DOM
                            }
                        }
                    }
                });
            // }
        }
    </script>
    
    <style>
        .navbar .nav-link:hover {
            background-color: rgba(46, 175, 35, 0.1);
            border-radius: 4px;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(46, 175, 35, 0.1);
            color: #2eaf23 !important;
        }
        .navbar .dropdown-menu {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .main-header {
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .profile-toggle {
            display: flex !important;
            align-items: center;
            /* background:rgb(243, 255, 243); */
            border-radius: 10px;
            padding: 4px 10px 4px 6px;
            min-width: 60px;
            min-height: 44px;
            /* box-shadow: 0 2px 5px rgba(46, 175, 35, 0.08); */
            /* transition: background 0.2s; */
        }
        .profile-img-square {
            border-radius: 6px;
            object-fit: cover;
            width: 34px;
            height: 34px;
            border: 1.5px solid #2eaf23;
            background: #fff;
            margin-right: 7px;
        }
        .profile-arrow {
            color: #222;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        /* Collapsed sidebar: only icons visible, text hidden, logo centered and smaller */
        .sidebar-collapsed .main-sidebar {
            width: 64px !important;
            min-width: 64px !important;
            transition: width 0.2s;
            overflow-x: visible !important;
            z-index: 1050;
            box-shadow: 2px 0 8px rgba(0,0,0,0.04);
        }
        .sidebar-collapsed .main-sidebar .brand-link {
            justify-content: center !important;
            text-align: center !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            height: 64px !important;
            display: flex !important;
            align-items: center !important;
        }
        .sidebar-collapsed .main-sidebar .brand-link img {
            margin: 0 auto !important;
            float: none !important;
            max-height: 40px !important;
            width: auto !important;
            transition: max-height 0.2s;
        }
        
        .sidebar-mini .main-sidebar .brand-link .brand-image {
            display: block;
        }
        .sidebar-mini.sidebar-collapsed .main-sidebar .brand-link .brand-image {
            display: none !important;
        }
        .sidebar-mini.sidebar-collapsed .main-sidebar .brand-link .brand-image-fav-icon {
            display: block !important;
        }
        .sidebar-mini .main-sidebar .brand-link .brand-image-fav-icon {
            display: none;
        }
        body.sidebar-collapsed .main-sidebar .brand-link {
            justify-content: center !important;
            text-align: center !important;
            padding: 0 !important;
            height: 64px !important;
            display: flex !important;
            align-items: center !important;
            background: #fff !important;
            width: 58px;
        }
        .sidebar-collapsed .main-sidebar .nav-link {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 44px;
            padding-left: 0 !important;
            padding-right: 0 !important;
            text-align: center !important;
            width: 48px;
        }
        .sidebar-collapsed .main-sidebar .nav-link .nav-icon {
            display: inline-block !important;
            font-size: 1.5rem !important;
            margin: 0 auto !important;
            text-align: center !important;
            min-width: 32px;
        }
        .sidebar-collapsed .main-sidebar .nav-link p {
            display: none !important;
        }
        .sidebar-collapsed .main-sidebar .nav-link .right {
            display: inline-block !important;
            float: none !important;
            margin-left: 0 !important;
        }
        .sidebar-collapsed .main-sidebar .nav-treeview {
            display: none !important;
        }
        .sidebar-collapsed .content-wrapper,
        .sidebar-collapsed .main-footer,
        .sidebar-collapsed .main-header {
            margin-left: 64px !important;
            transition: margin-left 0.2s;
        }
        /* Show submenus as floating on hover in collapsed mode */
        .sidebar-collapsed .main-sidebar .nav-item.has-treeview:hover > .nav-treeview {
            display: block !important;
            position: absolute;
            left: 64px;
            top: 0;
            min-width: 180px;
            background: #fff;
            z-index: 2000;
            box-shadow: 2px 2px 8px rgba(0,0,0,0.08);
            border-radius: 6px;
            padding: 8px 0;
        }
        .sidebar-collapsed .main-sidebar .nav-treeview .nav-link {
            justify-content: flex-start !important;
            text-align: left !important;
            padding-left: 1.5rem !important;
            height: 40px;
        }
        .sidebar-collapsed .main-sidebar .nav-treeview .nav-icon {
            font-size: 1.2rem !important;
            min-width: 24px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var fullscreenToggle = document.getElementById('fullscreenToggle');
            var fullscreenIcon = document.getElementById('fullscreenIcon');

            function isFullscreen() {
                return document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement;
            }

            function updateIcon() {
                if (isFullscreen()) {
                    fullscreenIcon.classList.remove('fa-expand');
                    fullscreenIcon.classList.add('fa-compress');
                    fullscreenToggle.title = "Compress";
                } else {
                    fullscreenIcon.classList.remove('fa-compress');
                    fullscreenIcon.classList.add('fa-expand');
                    fullscreenToggle.title = "Expand";
                }
            }

            fullscreenToggle.onclick = function(e) {
                e.preventDefault();
                if (!isFullscreen()) {
                    if (document.documentElement.requestFullscreen) {
                        document.documentElement.requestFullscreen();
                    } else if (document.documentElement.mozRequestFullScreen) {
                        document.documentElement.mozRequestFullScreen();
                    } else if (document.documentElement.webkitRequestFullscreen) {
                        document.documentElement.webkitRequestFullscreen();
                    } else if (document.documentElement.msRequestFullscreen) {
                        document.documentElement.msRequestFullscreen();
                    }
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    } else if (document.mozCancelFullScreen) {
                        document.mozCancelFullScreen();
                    } else if (document.webkitExitFullscreen) {
                        document.webkitExitFullscreen();
                    } else if (document.msExitFullscreen) {
                        document.msExitFullscreen();
                    }
                }
            };

            document.addEventListener('fullscreenchange', updateIcon);
            document.addEventListener('webkitfullscreenchange', updateIcon);
            document.addEventListener('mozfullscreenchange', updateIcon);
            document.addEventListener('MSFullscreenChange', updateIcon);

            var collapseBtn = document.getElementById('sidebarCollapseBtn');
            collapseBtn.addEventListener('click', function(e) {
                e.preventDefault();
                document.body.classList.toggle('sidebar-collapsed');
            });
        });
    </script>
</nav>
