@php
    // Permission helper: looks up by module_id instead of relying on array position,
    // so a missing/reordered entry can no longer cause "Undefined offset" errors.
    $__access = session('user_access', []);
    $can = function ($moduleId) use ($__access) {
        foreach ($__access as $row) {
            if (($row['module_id'] ?? null) == $moduleId) {
                return ($row['view'] ?? 0) == 1;
            }
        }
        return false;
    };
    // Admin role ID
    $isAdmin = session('user_role') == 1;
@endphp

<style>
    /* Mobile: left menu ko scroll karne ke liye */
    @media (max-width: 767.98px) {
        #sidebar-left {
            height: 100vh;
            height: 100dvh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        #sidebar-left .sidebar-header {
            flex: 0 0 auto;
        }
        #sidebar-left .nano {
            flex: 1 1 auto;
            min-height: 0;
            position: relative;
            overflow: hidden;
        }
        #sidebar-left .nano > .nano-content {
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            overflow-x: hidden;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
            padding-bottom: 80px; /* aakhri items browser bar ke peeche na chhupein */
        }
        #sidebar-left .nano > .nano-pane {
            display: none !important;
        }
    }
</style>

<aside id="sidebar-left" class="sidebar-left">
    <div class="sidebar-header">
        <div class="sidebar-title pt-2" style="display: flex; justify-content: space-between;">
            <a href="/home" class="logo col-11">
                <img src="/assets/img/white-logo-new.png" class="sidebar-logo" alt="MFI Logo" />
            </a>
            <div class="d-md-none toggle-sidebar-left col-1" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened" role="button" tabindex="0" aria-label="Close sidebar">
                <i class="fas fa-times" aria-hidden="true"></i>
            </div>
        </div>
        <div class="sidebar-toggle d-none d-md-block" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle" role="button" tabindex="0" aria-label="Toggle sidebar">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </div>
    </div>

    <div class="nano">
        <div class="nano-content">
            <nav id="menu" class="nav-main" role="navigation">
                <ul class="nav nav-main">
                    <li class="{{ request()->is('/') || request()->is('home') ? 'active' : '' }}">
                        <a class="nav-link" href="/">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <span>Home</span>
                        </a>
                    </li>

                    {{-- Users --}}
                    @if($can(1) || $can(2) || $isAdmin)
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-users" aria-hidden="true"></i>
                            <span>Users</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(1))
                            <li><a class="nav-link" href="{{ route('all-roles') }}">Roles</a></li>
                            @endif
                            @if($can(2))
                            <li><a class="nav-link" href="{{ route('all-users') }}">User Accounts</a></li>
                            @endif
                            @if($isAdmin)
                            <li><a class="nav-link" href="{{ route('all-modules') }}">Modules</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Items --}}
                    @if($can(3) || $can(4) || $can(5))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-cubes" aria-hidden="true"></i>
                            <span>Items</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(3))
                            <li><a class="nav-link" href="{{ route('all-item-groups') }}">Item Groups</a></li>
                            @endif
                            @if($can(4))
                            <li><a class="nav-link" href="{{ route('all-items') }}">Items</a></li>
                            @endif
                            @if($can(5))
                            <li><a class="nav-link" href="{{ route('all-items-2') }}">Item Pipes</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Accounts (City/Area links are disabled, so modules 41/42 no longer control this menu) --}}
                    @if($can(6) || $can(7) || $can(8))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-money-bill" aria-hidden="true"></i>
                            <span>Accounts</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(6))
                            <li><a class="nav-link" href="{{ route('all-acc') }}">Chart Of Accounts</a></li>
                            @endif
                            @if($can(7))
                            <li><a class="nav-link" href="{{ route('all-acc-groups') }}">COA Groups</a></li>
                            @endif
                            @if($can(8))
                            <li><a class="nav-link" href="{{ route('all-acc-sub-heads-groups') }}">COA Sub Heads</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Vouchers (PDC / module 37 was missing from the parent check) --}}
                    @if($can(9) || $can(10) || $can(37))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-file-invoice" aria-hidden="true"></i>
                            <span>Vouchers</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(9))
                            <li><a class="nav-link" href="{{ route('all-jv1') }}">Journal Voucher 1</a></li>
                            @endif
                            @if($can(10))
                            <li><a class="nav-link" href="{{ route('all-jv2-paginate') }}">Journal Voucher 2</a></li>
                            @endif
                            @if($can(37))
                            <li><a class="nav-link" href="{{ route('all-pdc') }}">PDC</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Purchase --}}
                    @if($can(11) || $can(12) || $can(13) || $can(14))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-file-import" aria-hidden="true"></i>
                            <span>Purchase</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(11))
                            <li><a class="nav-link" href="{{ route('all-purchases1') }}">Purchase 1</a></li>
                            @endif
                            @if($can(12))
                            <li><a class="nav-link" href="{{ route('all-purchases2-paginate') }}">Purchase 2</a></li>
                            @endif
                            @if($can(13))
                            <li><a class="nav-link" href="#">Purchase 1 Return</a></li>
                            @endif
                            @if($can(14))
                            <li><a class="nav-link" href="#">Purchase 2 Return</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Sale --}}
                    @if($can(15) || $can(16) || $can(17) || $can(18))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-file-export" aria-hidden="true"></i>
                            <span>Sale</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(15))
                            <li><a class="nav-link" href="{{ route('all-saleinvoices-paginate') }}">Sale 1</a></li>
                            @endif
                            @if($can(16))
                            <li><a class="nav-link" href="{{ route('all-sale2invoices-paginate') }}">Sale 2</a></li>
                            @endif
                            @if($can(17))
                            <li><a class="nav-link" href="#">Sale 1 Return</a></li>
                            @endif
                            @if($can(18))
                            <li><a class="nav-link" href="#">Sale 2 Return</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Stock Pipe --}}
                    @if($can(19) || $can(20) || $can(21))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-cube" aria-hidden="true"></i>
                            <span>Stock Pipe</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(19))
                            <li><a class="nav-link" href="{{ route('all-tstock-in') }}">Stock In</a></li>
                            @endif
                            @if($can(20))
                            <li><a class="nav-link" href="{{ route('all-tstock-out') }}">Stock Out</a></li>
                            @endif
                            @if($can(21))
                            <li><a class="nav-link" href="{{ route('all-tbad-dabs') }}">Stock Balance</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Stock Doors --}}
                    @if($can(22) || $can(23) || $can(24))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-door-open" aria-hidden="true"></i>
                            <span>Stock Doors</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(22))
                            <li><a class="nav-link" href="{{ route('all-stock-in') }}">Stock In</a></li>
                            @endif
                            @if($can(23))
                            <li><a class="nav-link" href="{{ route('all-stock-out') }}">Stock Out</a></li>
                            @endif
                            @if($can(24))
                            <li><a class="nav-link" href="{{ route('all-bad-dabs') }}">Stock Balance</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Purchase Orders --}}
                    @if($can(25) || $can(26))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-clipboard" aria-hidden="true"></i>
                            <span>Purchase Orders</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(25))
                            <li><a class="nav-link" href="{{ route('all-po') }}">P.O</a></li>
                            @endif
                            @if($can(26))
                            <li><a class="nav-link" href="{{ route('all-tpo') }}">P.O Pipe/Girder</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Quotations --}}
                    @if($can(27) || $can(28))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-file" aria-hidden="true"></i>
                            <span>Quotations</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(27))
                            <li><a class="nav-link" href="{{ route('all-quotation') }}">Quotation 1</a></li>
                            @endif
                            @if($can(28))
                            <li><a class="nav-link" href="{{ route('all-tquotation') }}">Quotation 2</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Others --}}
                    @if($can(29) || $can(30))
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-arrow-right" aria-hidden="true"></i>
                            <span>Others</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(29))
                            <li><a class="nav-link" href="{{ route('all-complains') }}">Complaints</a></li>
                            @endif
                            @if($can(30))
                            <li><a class="nav-link" href="{{ route('all-weight') }}">Weight</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Reports (parent previously had no permission check, so it showed empty for everyone) --}}
                    @if($can(31) || $can(32) || $can(33) || $can(34) || $can(35) || $can(36) || $can(38) || $can(39) || $can(40) || $isAdmin)
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i class="fa fa-file-pdf" style="font-size:16px;" aria-hidden="true"></i>
                            <span>Reports</span>
                        </a>
                        <ul class="nav nav-children">
                            @if($can(31))
                            <li><a class="nav-link" href="{{ route('rep-by-acc-name') }}">Account Name</a></li>
                            @endif
                            @if($can(32))
                            <li><a class="nav-link" href="{{ route('rep-by-acc-grp') }}">Account Group</a></li>
                            @endif
                            @if($can(35))
                            <li><a class="nav-link" href="{{ route('rep-daily-register') }}">Daily Register</a></li>
                            @endif

                            @if($can(38) || $can(39))
                            <li class="nav-parent">
                                <a class="nav-link" href="#"><span>Item Name</span></a>
                                <ul class="nav nav-children">
                                    @if($can(38))
                                    <li><a class="nav-link" href="{{ route('rep-by-item-name1') }}">By Item Name 1</a></li>
                                    @endif
                                    @if($can(39))
                                    <li><a class="nav-link" href="{{ route('rep-by-item-name2') }}">By Item Name 2</a></li>
                                    @endif
                                </ul>
                            </li>
                            @endif

                            @if($can(40))
                            <li><a class="nav-link" href="{{ route('rep-by-item-group') }}">Item Group</a></li>
                            @endif
                            @if($can(36))
                            <li><a class="nav-link" href="{{ route('rep-commissions') }}">Commissions</a></li>
                            @endif

                            @if($can(33) || $can(34))
                            <li class="nav-parent">
                                <a class="nav-link" href="#">
                                    <i class="fa fa-warehouse" style="font-size:16px;" aria-hidden="true"></i>
                                    <span>GoDown</span>
                                </a>
                                <ul class="nav nav-children">
                                    @if($can(33))
                                    <li><a class="nav-link" href="/rep-godown-by-item-name">By Item Name</a></li>
                                    @endif
                                    @if($can(34))
                                    <li><a class="nav-link" href="/rep-godown-by-group-name">By Item Group</a></li>
                                    @endif
                                </ul>
                            </li>
                            @endif

                            {{-- Factory: placeholder links (not implemented yet), so visible to admin only --}}
                            @if($isAdmin)
                            <li class="nav-parent">
                                <a class="nav-link" href="#">
                                    <i class="fa fa-industry" style="font-size:16px;" aria-hidden="true"></i>
                                    <span>Factory</span>
                                </a>
                                <ul class="nav nav-children">
                                    <li><a class="nav-link" href="#">By Item Name</a></li>
                                    <li><a class="nav-link" href="#">By Item Group</a></li>
                                </ul>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- Games (admin only) --}}
                    @if($isAdmin)
                    <li class="nav-parent">
                        <a class="nav-link" href="#">
                            <i style="font-size:16px" class="fa fa-gamepad" aria-hidden="true"></i>
                            <span>Games</span>
                        </a>
                        <ul class="nav nav-children">
                            <li><a class="nav-link" href="{{ route('games.snake') }}">Snake</a></li>
                            <li><a class="nav-link" href="{{ route('games.tictactoe') }}">Tic Tac Toe</a></li>
                            <li><a class="nav-link" href="{{ route('games.memory') }}">Memory Match</a></li>
                            <li><a class="nav-link" href="{{ route('games.space_invaders') }}">Space Invaders</a></li>
                            <li><a class="nav-link" href="{{ route('games.brick_breaker') }}">Brick Breaker</a></li>
                        </ul>
                    </li>
                    @endif
                </ul>
            </nav>
        </div>

        <script>
            // Maintain scroll position (guarded: localStorage can throw, element can be missing)
            try {
                var pos = localStorage.getItem('sidebar-left-position');
                var sidebarLeft = document.querySelector('#sidebar-left .nano-content');
                if (pos !== null && sidebarLeft) {
                    sidebarLeft.scrollTop = pos;
                }
            } catch (e) {}
        </script>
    </div>
</aside>