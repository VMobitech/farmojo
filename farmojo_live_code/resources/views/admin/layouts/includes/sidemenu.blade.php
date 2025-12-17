@php
  use Illuminate\Support\Facades\Route;
  $settingsdata = App\Models\SiteSettings::where('id', 1)->first();
  $masterActive = Route::is('countries.*') || Route::is('states.*') || Route::is('districts.*') ||
                  Route::is('mandals.*') || Route::is('crops.*') || Route::is('professions.*');
  $pageActive = Route::is('aboutusapp.*') || Route::is('termsconditions.*') || Route::is('disclaimer.*');
  $eventsActive = Route::is('events.*') || Route::is('sub-events.*');
  $agriguideActive = Route::is('agri-guide-categories.*') || Route::is('agriguide-pdfs.*') || Route::is('agriguide-videos.*');
  $agrisupportActive = Route::is('agri-support-categories.*') || Route::is('agri-support-subcategories.*');
  $tradehubActive = Route::is('tradehub-categories.*') ||
                      Route::is('tradehub-subcategories.*') ||
                      Route::is('tradehub-innercategories.*') ||
                      Route::is('tradehub-innersubcategories.*');

@endphp

<aside class="main-sidebar sidebar-light-primary elevation-4" style="background: #ffffff;">
    <!-- Brand Logo -->
    <a href="{{ route('admin.dashboard') }}" class="brand-link text-center d-flex justify-content-center align-items-center"
       style="border-bottom: 1px solid rgba(46, 175, 35, 0.2); height: 70px;">
        <img src="{{ asset($settingsdata->logo) }}" alt="Farmojo Logo" class="brand-image"
             style="opacity: 1; max-height: 65px; float: none; margin: 0; object-fit: contain;">

             <img src="{{ asset($settingsdata->fav_icon) }}" alt="Farmojo Logo" class="brand-image-fav-icon"
             style="opacity: 1; max-height: 65px; float: none; margin: 0; object-fit: contain;">
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview" role="menu" data-accordion="false">

                <style>
                    .nav-link { color: #000 !important; }
                    .nav-link:not(.active) i.nav-icon { color: #2eaf23 !important; }
                    .nav-link:not(.active):hover { background-color: rgba(46, 175, 35, 0.1) !important; }
                    .nav-link.active { background-color: #2eaf23 !important; color: #fff !important; }
                    .nav-link.active i.nav-icon { color: #fff !important; }
                    .nav-sidebar .nav-item { margin-bottom: 4px; }
                    .nav-sidebar .nav-link {
                        border: 1px solid rgba(0, 0, 0, 0.05);
                        border-radius: 6px;
                        padding: 8px 10px;
                        transition: background-color 0.2s ease;
                    }
                    .nav-sidebar .nav-link:not(.active) { background-color: #fff; }
                    .nav-sidebar .nav-link:not(.active):hover {
                        background-color: rgba(46, 175, 35, 0.07) !important;
                        border-color: rgba(46, 175, 35, 0.15);
                    }
                    .nav-sidebar .nav-link.active {
                        background-color: #2eaf23 !important;
                        color: #fff !important;
                        border: none;
                    }
                </style>

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- App Users -->
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ Route::is('users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>App Users</p>
                    </a>
                </li>

                <li class="nav-item has-treeview {{ Route::is('contactform.*') || Route::is('exportcontactform.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Route::is('contactform.*') || Route::is('exportcontactform.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            Forms Data
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <!-- Contact Form -->
                        <li class="nav-item">
                            <a href="{{ route('contactform.index') }}" class="nav-link {{ Route::is('contactform.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-envelope"></i>
                                <p>Contact Form</p>
                            </a>
                        </li>

                        <!-- Export Form -->
                        <li class="nav-item">
                            <a href="{{ route('exportcontactform.index') }}" class="nav-link {{ Route::is('exportcontactform.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-shipping-fast"></i>
                                <p>Export Form</p>
                            </a>
                        </li>
                    </ul>
                </li>

               

                <!-- Master Data Dropdown -->
                <li class="nav-item has-treeview {{ $masterActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $masterActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                            Master Data
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('crops.index') }}" class="nav-link {{ Route::is('crops.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="fas fa-seedling nav-icon"></i>
                                <p>Crops</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('countries.index') }}" class="nav-link {{ Route::is('countries.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="fas fa-globe nav-icon"></i>
                                <p>Countries</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('states.index') }}" class="nav-link {{ Route::is('states.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="fas fa-map-marker-alt nav-icon"></i>
                                <p>States</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('districts.index') }}" class="nav-link {{ Route::is('districts.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="fas fa-map-pin nav-icon"></i>
                                <p>Districts</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mandals.index') }}" class="nav-link {{ Route::is('mandals.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="fas fa-map nav-icon"></i>
                                <p>Mandals</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('professions.index') }}" class="nav-link {{ Route::is('professions.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="fas fa-briefcase nav-icon"></i>
                                <p>Professions</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Push Notifications -->
                <li class="nav-item">
                    <a href="{{ route('push-notifications.index') }}" class="nav-link {{ Route::is('push-notifications.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>Push Notifications</p>
                    </a>
                </li>
                <li class="nav-item has-treeview {{ $tradehubActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $tradehubActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-store"></i>
                        <p>
                            Trade Hub
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('tradehub-categories.index') }}" class="nav-link {{ Route::is('tradehub-categories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-layer-group"></i>
                                <p>Categories</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('tradehub-subcategories.index') }}" class="nav-link {{ Route::is('tradehub-subcategories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-sitemap"></i>
                                <p>Sub Categories</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('tradehub-innercategories.index') }}" class="nav-link {{ Route::is('tradehub-innercategories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-stream"></i>
                                <p>Inner Categories</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('tradehub-innersubcategories.index') }}" class="nav-link {{ Route::is('tradehub-innersubcategories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-th-list"></i>
                                <p>Single Categories</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Events Dropdown -->
                <li class="nav-item has-treeview {{ $eventsActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $eventsActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>
                            Events
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <!-- Events -->
                        <li class="nav-item">
                            <a href="{{ route('events.index') }}" class="nav-link {{ Route::is('events.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="fas fa-calendar nav-icon"></i>
                                <p>Events</p>
                            </a>
                        </li>

                        <!-- Sub Events -->
                        <li class="nav-item">
                            <a href="{{ route('sub-events.index') }}" class="nav-link {{ Route::is('sub-events.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="fas fa-calendar-plus nav-icon"></i>
                                <p>Sub Events</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Agri Guide Dropdown -->
                <li class="nav-item has-treeview {{ $agriguideActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $agriguideActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            Agri Guide
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('agri-guide-categories.index') }}" class="nav-link {{ Route::is('agri-guide-categories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-layer-group"></i>
                                <p>Categories</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('agriguide-pdfs.index') }}" class="nav-link {{ Route::is('agriguide-pdfs.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-file-pdf"></i>
                                <p>PDFs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('agriguide-videos.index') }}" class="nav-link {{ Route::is('agriguide-videos.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-video"></i>
                                <p>Videos</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('crop-essentials.index') }}" class="nav-link {{ Route::is('crop-essentials.*') ? 'active' : '' }}"> 
                        <i class="nav-icon fas fa-vial"></i>
                        <p>Crop Essentials</p> 
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('agri-news.index') }}" class="nav-link {{ Route::is('agri-news.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>Agri News</p>
                    </a>
                </li>

                

                <!-- Agri Support Dropdown -->
                <li class="nav-item has-treeview {{ $agrisupportActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $agrisupportActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-seedling"></i> {{-- Updated icon to suit "Support" --}}
                        <p>
                            Agri Support
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('agri-support-categories.index') }}" class="nav-link {{ Route::is('agri-support-categories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-layer-group"></i>
                                <p>Categories</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('agri-support-subcategories.index') }}" class="nav-link {{ Route::is('agri-support-subcategories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-sitemap"></i>
                                <p>Sub Categories</p>
                            </a>
                        </li>

                        
                    </ul>
                </li>

                <li class="nav-item has-treeview {{ Route::is('warehouse-categories.*') || Route::is('warehouse-sub-categories.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ Route::is('warehouse-categories.*') || Route::is('warehouse-sub-categories.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-warehouse"></i>
                        <p>
                            Warehouses
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('warehouse-categories.index') }}" class="nav-link {{ Route::is('warehouse-categories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-layer-group"></i>
                                <p>Categories</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('warehouse-sub-categories.index') }}" class="nav-link {{ Route::is('warehouse-sub-categories.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i>
                                <i class="nav-icon fas fa-sitemap"></i>
                                <p>Sub Categories</p>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('others-module.index') }}" 
                    class="nav-link {{ Route::is('others-module.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-th"></i>
                        <p>Others Module</p>
                    </a>
                </li>

                <!-- Web Content Dropdown -->
                <li class="nav-item has-treeview {{ $pageActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $pageActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>
                            Web Content
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <!-- About Us -->
                        <li class="nav-item">
                            <a href="{{ route('aboutusapp.edit') }}" class="nav-link {{ Route::is('aboutusapp.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="nav-icon fas fa-info-circle"></i>
                                <p>About Us</p>
                            </a>
                        </li>

                        <!-- Terms & Conditions -->
                        <li class="nav-item">
                            <a href="{{ route('termsconditions.edit') }}" class="nav-link {{ Route::is('termsconditions.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="nav-icon fas fa-file-contract"></i>
                                <p>Terms & Conditions</p>
                            </a>
                        </li>

                        <!-- Disclaimer -->
                        <li class="nav-item">
                            <a href="{{ route('disclaimer.edit') }}" class="nav-link {{ Route::is('disclaimer.*') ? 'active' : '' }}">
                                <i class="fas fa-arrow-right" style="margin-left: 1.2rem; margin-right: 0.2rem; font-size: 0.7rem; color: #2eaf23;"></i><i class="nav-icon fas fa-exclamation-triangle"></i>
                                <p>Disclaimer</p>
                            </a>
                        </li>
                    </ul>
                </li>

                

                 <!-- Logs -->
                <li class="nav-item">
                    <a href="{{ route('logs.index') }}" class="nav-link {{ Route::is('logs.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Logs</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove menu-open class on load to allow user to toggle
    const treeviews = document.querySelectorAll('.nav-item.has-treeview');
    treeviews.forEach(function(tv) {
        if (tv.classList.contains('menu-open')) {
            // We want it open on initial load if it's active, but then allow toggle.
            // The default behavior is preventing collapse if a child is active.
            // A simple approach is to just let the user open it.
            if(tv.querySelector('.nav-link.active')){
                // It's an active treeview. The problem is it cannot be closed.
                // The click handler should toggle 'menu-open'
            }
        }
    });

    // The AdminLTE treeview handler should be doing its job, but it seems
    // the server-side rendering of 'menu-open' makes it stubborn.
    // Let's re-bind or ensure the toggle works.
    const treeviewLinks = document.querySelectorAll('.nav-sidebar .has-treeview > .nav-link');
    treeviewLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.parentElement;
            const subtree = parent.querySelector('.nav-treeview');
            if (parent.classList.contains('menu-open')) {
                parent.classList.remove('menu-open');
                if (subtree) {
                    // Basic slide-up
                    subtree.style.display = 'none';
                }
            } else {
                parent.classList.add('menu-open');
                if (subtree) {
                    // Basic slide-down
                    subtree.style.display = 'block';
                }
            }
        }, true); // Use capturing to make sure our handler runs
    });

    if (window.innerWidth < 992) { // Only for mobile/tablet
        document.querySelectorAll('.main-sidebar .nav-item.has-treeview > .nav-link').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (document.body.classList.contains('sidebar-collapsed')) {
                    e.preventDefault();
                    var parent = this.parentElement;
                    var submenu = parent.querySelector('.nav-treeview');
                    if (submenu.style.display === 'block') {
                        submenu.style.display = 'none';
                    } else {
                        submenu.style.display = 'block';
                        submenu.style.position = 'absolute';
                        submenu.style.left = '4.6rem';
                        submenu.style.top = '0';
                        submenu.style.minWidth = '180px';
                        submenu.style.background = '#fff';
                        submenu.style.zIndex = '2000';
                        submenu.style.boxShadow = '2px 2px 8px rgba(0,0,0,0.08)';
                        submenu.style.borderRadius = '6px';
                        submenu.style.padding = '8px 0';
                    }
                }
            });
        });
    }
});
</script>

<style>
body.sidebar-collapsed .main-sidebar {
    width: 64px !important;
    min-width: 64px !important;
    background: #fff !important;
    transition: width 0.2s;
    overflow-x: visible !important;
    z-index: 1050;
    box-shadow: 2px 0 8px rgba(0,0,0,0.04);
}
body.sidebar-collapsed .main-sidebar .brand-link {
    justify-content: center !important;
    text-align: center !important;
    padding: 0 !important;
    height: 64px !important;
    display: flex !important;
    align-items: center !important;
    background: #fff !important;
}
body.sidebar-collapsed .main-sidebar .brand-link img {
    margin: 0 auto !important;
    float: none !important;
    max-height: 40px !important;
    width: auto !important;
    display: block !important;
    transition: max-height 0.2s;
}
body.sidebar-collapsed .main-sidebar .nav-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    height: 44px;
    padding: 0 !important;
    text-align: center !important;
    background: #fff !important;
    border-radius: 8px;
    margin: 4px 0;
}
body.sidebar-collapsed .main-sidebar .nav-link .nav-icon {
    display: inline-block !important;
    font-size: 1.6rem !important;
    color: #2eaf23 !important;
    margin: 0 auto !important;
    text-align: center !important;
    min-width: 32px;
}
body.sidebar-collapsed .main-sidebar .nav-link p,
body.sidebar-collapsed .main-sidebar .nav-link .right {
    display: none !important;
}
body.sidebar-collapsed .main-sidebar .nav-treeview {
    display: none !important;
}
body.sidebar-collapsed .content-wrapper,
body.sidebar-collapsed .main-footer,
body.sidebar-collapsed .main-header {
    margin-left: 64px !important;
    transition: margin-left 0.2s;
}
body.sidebar-collapsed .main-sidebar .nav-item.has-treeview:hover > .nav-treeview {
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
body.sidebar-collapsed .main-sidebar .nav-treeview .nav-link {
    justify-content: flex-start !important;
    text-align: left !important;
    padding-left: 1.5rem !important;
    height: 40px;
}
body.sidebar-collapsed .main-sidebar .nav-treeview .nav-icon {
    font-size: 1.2rem !important;
    min-width: 24px;
    color: #2eaf23 !important;
}
</style>
