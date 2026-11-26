<div class="navbar">
    <h2>Restaurant & Cafe System</h2>

    <div class="nav-links">
        @if (Route::has('employee.index'))
            <a href="{{ route('employee.index') }}">Employee Data</a>
        @endif

        @if (Route::has('menu.index'))
            <a href="{{ route('menu.index') }}">Menu Book</a>
        @endif

        @if (Route::has('tables.index'))
            <a href="{{ route('tables.index') }}">Table & Area</a>
        @endif

        <a href="{{ route('suppliers.index') }}">Supplier</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                Logout
            </button>
        </form>
    </div>
</div>
