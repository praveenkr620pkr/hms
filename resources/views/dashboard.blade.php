<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard</h2>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger">Logout</button>
        </form>
    </div>
    <div class="card">
        <div class="card-body">
            <h4>Hi, {{ auth()->user()->name }}</h4>
            <p>Welcome to your dashboard!</p>
        </div>
    </div>

     <div class="row">
            <div class="col-7">
                <h1>All Users</h1>
                <table class=" table table-bordered table-striped ">
                    <tr>
                        <th>id</th>
                        <th>name</th>
                        <th>email</th>
                    </tr>
                    @foreach ($data as $id => $user )
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }} </td>
                    </tr>
                    @endforeach
                </table>
                <div class="mt-5">
                    {{ $data->links() }}
                </div>
            </div>
        </div>
</div>
</body>
</html> 