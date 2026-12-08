@if (
        auth()->user()->hasAnyPermission([
            'worksheetom.oman',
            'worksheetom.komisisalesman',
            'worksheetom.insentifom',
            'worksheetom.komisidriverhelper',
            'worksheetom.costratio',
            'worksheetom.visitpelanggan',
            'worksheetom.monitoringretur',
            'worksheetom.monitoringprogram',
            'worksheetom.kebutuhancabang',
            'worksheetom.produkexpired',
            'worksheetom.evaluasisharing',
            'worksheetom.bbm',
            'worksheetom.ratiobs',
            'worksheetom.dokumenopname',
            'ajuanprogramikatan.index',
            'pencairanprogramikt.index',
            'pencairanprogram.index',
            'ajuankumulatif.index',
            'programikatan2026.index',
            'programmarketing.index',
            'pengirimandriver.index',
            'fpb.index',
        ])
    )
    <li class="menu-item {{ request()->is([
            'worksheetom/omancabang',
            'worksheetom/oman',
            'worksheetom/komisisalesman',
            'worksheetom/insentifom',
            'worksheetom/komisidriverhelper',
            'worksheetom/costratio',
            'visitpelanggan',
            'worksheetom/monitoringretur',
            'worksheetom/monitoringprogram',
            'worksheetom/kebutuhancabang',
            'worksheetom/produkexpired',
            'worksheetom/evaluasisharing',
            'worksheetom/bbm',
            'worksheetom/ratiobs',
            'worksheetom/dokumenopname',
            'worksheetom/dokumenopname/*',
            'worksheetom/*',
            'pengirimandriver',
            'pengirimandriver/*',
            'fpb',
            'fpb/*',
            'fpbpengiriman',
            'fpbpengiriman/*',
            'ajuanprogramikatan',
            'ajuanprogramikatan/*',
            'pencairanprogramikatan',
            'pencairanprogramikatan/*',
            'pencairanprogram',
            'pencairanprogram/*',
            'ajuankumulatif',
            'ajuankumulatif/*',
            'programikatan2026',
            'programikatan2026/*',
            'pencairanprogramikatan2026',
            'pencairanprogramikatan2026/*',
            'settingkomisidriverhelper',
        ])
            ? 'open'
            : '' }}">

        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-box"></i>
            <div>Worksheet OM</div>
            @if ($notifikasi_ajuan_program > 0)
                <div class="badge bg-danger rounded-pill ms-auto">{{ $notifikasi_ajuan_program }}</div>
            @endif
        </a>
        <ul class="menu-sub">
            @can('omancabang.index')
                <li class="menu-item {{ request()->is('worksheetom/oman') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.oman') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>OMAN</div>
                    </a>
                </li>
            @endcan

            @can('mkt.komisisalesman')
                <li class="menu-item {{ request()->is('worksheetom/komisisalesman') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.komisisalesman') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Komisi Salesman</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.insentifom')
                <li class="menu-item {{ request()->is('worksheetom/insentifom') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.insentifom') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Insentif OM</div>
                    </a>
                </li>
            @endcan

            @can('mkt.komisidriverhelper')
                <li class="menu-item {{ request()->is('settingkomisidriverhelper') ? 'active' : '' }}">
                    <a href="{{ route('settingkomisidriverhelper.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Komisi Driver Helper</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.costratio')
                <li class="menu-item {{ request()->is('worksheetom/costratio') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.costratio') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Cost Ratio</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.visitpelanggan')
                <li class="menu-item {{ request()->is(['worksheetom/visitpelanggan', 'worksheetom/visitpelanggan/*']) ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.visitpelanggan') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Validasi Faktur</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.monitoringretur')
                <li class="menu-item {{ request()->is('worksheetom/monitoringretur') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.monitoringretur') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Monitoring Retur</div>
                    </a>
                </li>
            @endcan

            @canany(['monitoringprogram.index', 'programmarketing.index'])
                <li class="menu-item {{ request()->is(
                    'monitoringprogram',
                    'ajuanprogramikatan',
                    'ajuanprogramikatan/*',
                    'pencairanprogram',
                    'pencairanprogram/*',
                    'pencairanprogramikatan',
                    'pencairanprogramikatan/*',
                    'ajuankumulatif',
                    'ajuankumulatif/*',
                    'programikatan2026',
                    'programikatan2026/*',
                    'pencairanprogramikatan2026',
                    'pencairanprogramikatan2026/*',
                )
                    ? 'active'
                    : '' }}">
                    @if ($level_user == 'manager keuangan' || $level_user == 'staff keuangan')
                        <a href="{{ route('programmarketing.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-box"></i>
                            <div>Program Marketing</div>
                            @if ($notifikasi_ajuan_program > 0)
                                <div class="badge bg-danger rounded-pill ms-auto">{{ $notifikasi_ajuan_program }}</div>
                            @endif
                        </a>
                    @else
                        <a href="{{ route('programmarketing.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-box"></i>
                            <div>Program Marketing</div>
                            @if ($notifikasi_ajuan_program > 0)
                                <div class="badge bg-danger rounded-pill ms-auto">{{ $notifikasi_ajuan_program }}</div>
                            @endif
                        </a>
                    @endif

                </li>
            @endcanany

            @can('worksheetom.kebutuhancabang')
                <li class="menu-item {{ request()->is('worksheetom/kebutuhancabang') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.kebutuhancabang') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Kebutuhan Cabang</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.produkexpired')
                <li class="menu-item {{ request()->is('worksheetom/produkexpired') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.produkexpired') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Produk Expired</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.evaluasisharing')
                <li class="menu-item {{ request()->is('worksheetom/evaluasisharing') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.evaluasisharing') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Evaluasi Sharing</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.bbm')
                <li class="menu-item {{ request()->is('worksheetom/bbm') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.bbm') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>BBM</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.ratiobs')
                <li class="menu-item {{ request()->is('worksheetom/ratiobs') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.ratiobs') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Ratio BS</div>
                    </a>
                </li>
            @endcan

            @can('worksheetom.dokumenopname')
                <li class="menu-item {{ request()->is('worksheetom/dokumenopname') ? 'active' : '' }}">
                    <a href="{{ route('worksheetom.dokumenopname') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-box"></i>
                        <div>Upload Dok. Opname</div>
                    </a>
                </li>
            @endcan

            @can('pengirimandriver.index')
                <li class="menu-item {{ request()->is(['pengirimandriver', 'pengirimandriver/*']) ? 'active' : '' }}">
                    <a href="{{ route('pengirimandriver.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-truck"></i>
                        <div>Pengiriman Driver</div>
                    </a>
                </li>
            @endcan

            @can('fpb.index')
                <li class="menu-item {{ request()->is(['fpb', 'fpb/*']) ? 'active' : '' }}">
                    <a href="{{ route('fpb.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
                        <div>FPB</div>
                    </a>
                </li>
            @endcan

            @canany(['fpb.index', 'pengirimandriver.index'])
                <li class="menu-item {{ request()->is(['fpbpengiriman', 'fpbpengiriman/*']) ? 'active' : '' }}">
                    <a href="{{ route('fpbpengiriman.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                        <div>FPB & Pengiriman</div>
                    </a>
                </li>
            @endcanany
        </ul>
    </li>
@endif