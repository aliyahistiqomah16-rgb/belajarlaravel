@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Data Customers</h3>
        <a href="{{ route('customers.create') }}" class="btn btn-primary my-3">Add New Customers</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Province</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($customers->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center text-muted">Customers is empty.</td>
                    </tr>
                @endif
                @foreach ($customers as $customers )
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$customers->name}}</td>
                        <td>{{$customers->address}}</td>
                        <td>{{$customers->province}}</td>
                        <td>{{$customers->city}}</td>
                        <td>{{$customers->phone}}</td>
                        <td>{{$customers->email}}</td>
                        <td>
                            <a href="{{ route('customers.show', $customers->id) }}" class="btn btn-sm btn-secondary">Show</a>
                            <a href="{{ route('customers.edit', $customers->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <a href="javascript:;" onclick="handleDelete('{{ $customers->id }}')" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                    
                @endforeach
            </tbody>
        </table>
    </div>

    <form action="" id="form-delete" method="POST">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        function handleDelete(id) {
            Swal.fire({
            title: "Apakah kamu yakin?",
            text: "Data yang dihapus tidak bisa dikembalikan.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#343a40",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"

            }).then((result) => {
                 if (result.isConfirmed) {
                    var form = document.getElementById('form-delete');
                    form.setAttribute('action', '{{ url("/customers") }}/' + id);
                    form.submit(); 
                }
            });
        }
    </script>  
@endpush  