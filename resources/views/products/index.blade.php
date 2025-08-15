@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Data Products</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary my-3">Add New Products</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Suppliers ID</th>
                    <th>Name</th>
                    <th>Images</th>
                    <th>Stock</th>
                    <th>Unit</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($products->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center text-muted">Products is empty.</td>
                    </tr>
                @endif
                @foreach ($products as $products )
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$products->suppliers_id}}</td>
                        <td>{{$products->name}}</td>
                        <td>
                            @if ($products->images)
                            <img src="{{ asset('storage/images/' . $products->images) }}" alt="{{ $products->name }}" width="80">
                                
                            @endif
                        </td>
                        <td>{{$products->stock}}</td>
                        <td>{{$products->unit}}</td>
                        <td>{{$products->price}}</td>
                        <td>{{$products->discount}}</td>
                        <td>{{$products->description}}</td>
                         <td>
                            <a href="{{ route('products.show', $products->id) }}" class="btn btn-sm btn-secondary">Show</a>
                            <a href="{{ route('products.edit', $products->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <a href="javascript:;" onclick="handleDelete('{{ $products->id }}')" class="btn btn-sm btn-danger">Hapus</a>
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
                    form.setAttribute('action', '{{ url("/products") }}/' + id);
                    form.submit(); 
                }
            });
        }
    </script>  
@endpush  

    