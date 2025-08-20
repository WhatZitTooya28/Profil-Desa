<div class="left-side-bar">
    <div class="brand-logo">
        <a href="">
            <img src="{{url('deskapp-master/vendors/images/fruitaa.png')}}" alt="" class="dark-logo" />
            <img
                src="{{url('deskapp-master/vendors/images/fruitaa.png')}}"
                alt=""
                class="light-logo"
            />
        </a>
        <div class="close-sidebar" data-toggle="left-sidebar-close">
            <i class="ion-close-round"></i>
        </div>
    </div>
    <div class="menu-block customscroll">
        <div class="sidebar-menu">
            <ul id="accordion-menu">
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon bi bi-house"></span
                        ><span class="mtext">Home</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="{{ url('/admin') }}">Home</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon bi bi-table"></span
                        ><span class="mtext">Tables</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="{{ url('/produk') }}">Daftar Produk</a></li>
                        <li><a href="{{ url('/kategori') }}">Daftar Kategori</a></li>
                        <li><a href="{{ url('/satuan') }}">Daftar Satuan</a></li>
                        <li><a href="{{ url('/penjualan') }}">Daftar Penjualan</a></li>
                        <li><a href="{{ url('/pemasok') }}">Daftar Pemasok</a></li>
                        <li><a href="{{ url('/pembelian') }}">Daftar Pembelian</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>