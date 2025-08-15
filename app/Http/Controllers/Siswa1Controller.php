<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa1;
class Siswa1Controller extends Controller
{
    public function index()
    {
        $siswa1 = Siswa1::all(); 
        return view ('siswa1.index', compact('siswa1'));
    }

    public function create()
    {
        
        return view ('siswa1.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa1,nis',
            'nama' => 'required|min:3|max:64',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ], [
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah ada, silahakan ganti data NIS',
            'nama.required' => 'Nama harus diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'nama.max' => 'Nama maksimal 64 karakter',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'alamat.required' => 'Alamat harus diisi',
        ]);

        $siswa1=Siswa1::create($request->all());
        return redirect()->route('siswa1.index');
    }

    public function show($id)
    {
        $siswa1 = Siswa1::find($id); 
        return view ('siswa1.show', compact('siswa1'));
    }

     public function edit($id)
    {
        $siswa1 = Siswa1::find($id);
        return view ('siswa1.edit', compact('siswa1')); 

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nis' => 'required|unique:siswa1,nis,' .$id,
            'nama' => 'required|min:3|max:64',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ], [
            'nis.required' => 'NIS harus diisi',
            'nis.unique' => 'NIS sudah ada, silahakan ganti data NIS',
            'nama.required' => 'Nama harus diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'nama.max' => 'Nama maksimal 64 karakter',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'alamat.required' => 'Alamat harus diisi',
        ]);

        $siswa1 = Siswa1::find($id);
        $siswa1->update($request->all());
        return redirect()->route('siswa1.index');

    }

    public function destroy($id)
    {
        $siswa1 = Siswa1::find($id)->delete();
        return redirect()->back();
    }




}
