@extends('layouts.main')
@section('content')
<h1 style="color: blue"></h1>
<form>
  <div class="form-group">
    <label for="Nama:">Nama</label>
    <input type="nama" class="form-control" id="inputNama" placeholder="Masukkan nama.">
  </div>
  <br>
  <div class="form-group">
    <label for="NIM:">NIM</label>
    <input type="nim" class="form-control" id="inputNIM" placeholder="Masukkan NIM.">
  </div>
  <br>
<div class="form-group">
    <label for="Email">Email</label>
    <input type="email" class="form-control" id="inputEmail" placeholder="Masukkan email.">
  </div>
  <br>
  <div class="form-group">
    <label for="Email">Alamat</label>
    <input type="alamat" class="form-control" id="inputAlamat" placeholder="Masukkan alamat (nama kota saja).">
  </div>
  <br>
  <div class="form-group">
    <label for="prodi">Program Studi</label>
    <select class="form-control" id="prodi">
      <option>Teknik Informatika</option>
      <option>Teknik Elektro</option>
      <option>Teknik Sipil</option>
      <option>Teknik Mesin</option>
      <br>
    </select>
    <br>
    <button type="submit" class="btn btn-primary">Submit</button>
  </div>
  </form>
@endsection

