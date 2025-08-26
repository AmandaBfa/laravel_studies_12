<div class="d-flex text-white justify-content-between p-3" style="background-color: black;">
    <div>
        Username: <strong>{{ Auth::user()->name }}</strong>
    </div>
    <div>
        <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-danger">Logout</a>
    </div>

</div>
