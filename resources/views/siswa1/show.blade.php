@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Siswa</h3>

        <table class="table table-bordered table-stringped">
            <tr>
                <th width='25%'>NIS</th>
                <th width='10px'>:</th>
                <td>{{ $siswa1->nis}}</td>
            </tr>
            <tr>
                <th width='25%'>Nama Siswa</th>
                <th width='10px'>:</th>
                <td>{{ $siswa1->nama}}</td>
            </tr>
            <tr>
                <th width='25%'>Umur</th>
                <th width='10px'>:</th>
                <td>{{ $siswa1->umur}}</td>
            </tr>
            <tr>
                <th width='25%'>Jenis Kelamin</th>
                <th width='10px'>:</th>
                <td>{{ $siswa1->jenis_kelamin =='L' ? 'Laki-laki' : 'Perempuan'}}</td>
            </tr>
            <tr>
                <th width='25%'>Tempat, Tanggal Lahir</th>
                <th width='10px'>:</th>
                <td>{{ $siswa1->tempat_lahir}}, {{ Carbon\carbon::parse($siswa1->tanggal_lahir)->isoFormat('DD MMMM Y')}}</td>
            </tr>
            <tr>
                <th width='25%'>Alamat</th>
                <th width='10px'>:</th>
                <td>{{ $siswa1->alamat}}</td>
            </tr>
            <tr>
                <th width='25%'>Nomor Telepon</th>
                <th width='10px'>:</th>
                <td>{{ $siswa1->no_telp}}</td>
            </tr>
            <tr>
                <th width='25%'>DiBuat Pada</th>
                <th width='10px'>:</th>
                <td>{{ Carbon\carbon::parse($siswa1->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
            </tr>
            <tr>
                <th width='25%'>Diperbarui Pada</th>
                <th width='10px'>:</th>
                <td>{{ Carbon\carbon::parse($siswa1->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
            </tr>
        </table>

    <div class="mt-3">
       <a href="{{ route('siswa1.index') }}">Kembali</a>
       <a href="{{ route('siswa1.index') }}">Edit</a>
    </div>
 </div>
@endsection