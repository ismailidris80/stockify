<x-sidebar-dashboard>
    <!-- Menu Barang -->
    <x-sidebar-menu-dashboard routeName="barang.index" title="Kelola Barang" icon="
        <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
            <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'/>
        </svg>
    "/>
    
    <!-- Menu Transaksi -->
    <x-sidebar-menu-dashboard routeName="transactions.index" title="Transaksi" icon="
        <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
            <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 6v6m0 0v6m0-6h6m-6 0H6'/>
        </svg>
    "/>
    
    <!-- Menu Laporan -->
    <x-sidebar-menu-dropdown-dashboard routeName="reports.*" title="Laporan & Analisis" icon="
        <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
            <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'/>
        </svg>
    ">
        <x-sidebar-menu-dropdown-item-dashboard routeName="reports.dashboard" title="Dashboard"/>
        <x-sidebar-menu-dropdown-item-dashboard routeName="reports.stock" title="Laporan Stok"/>
        <x-sidebar-menu-dropdown-item-dashboard routeName="reports.transaction" title="Laporan Transaksi"/>
        <x-sidebar-menu-dropdown-item-dashboard routeName="reports.trend" title="Trend Stok"/>
    </x-sidebar-menu-dropdown-dashboard>
    
</x-sidebar-dashboard>
-
