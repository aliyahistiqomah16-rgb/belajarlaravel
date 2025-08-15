@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Customers</h3>

        <table class="table table-bordered table-stringped">
            <tr>
                <th width='25%'>Name</th>
                <th width='10px'>:</th>
                <td>{{ $customers->name}}</td>
            </tr>

            <tr>
                <th width='25%'>Address</th>
                <th width='10px'>:</th>
                <td>{{ $customers->address}}</td>
            </tr>

            <tr>
                <th width='25%'>Province</th>
                <th width='10px'>:</th>
                <td>{{ $customers->province}}</td>
            </tr>

            <tr>
                <th width='25%'>City</th>
                <th width='10px'>:</th>
                <td>{{ $customers->city}}</td>
            </tr>

            <tr>
                <th width='25%'>Phone</th>
                <th width='10px'>:</th>
                <td>{{ $customers->phone}}</td>
            </tr>

            <tr>
                <th width='25%'>Email</th>
                <th width='10px'>:</th>
                <td>{{ $customers->email}}</td>
            </tr>
            
            <tr>
                <th width='25%'>DiBuat Pada</th>
                <th width='10px'>:</th>
                <td>{{ Carbon\carbon::parse($customers->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
            </tr>
            <tr>
                <th width='25%'>Diperbarui Pada</th>
                <th width='10px'>:</th>
                <td>{{ Carbon\carbon::parse($customers->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
            </tr>
        </table>

    <div class="mt-3">
       <a href="{{ route('customers.index') }}">Kembali</a>
       <a href="{{ route('customers.index') }}">Edit</a>
    </div>
 </div>
@endsection