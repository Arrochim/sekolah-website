@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/ppdb.css') }}">
@endpush

@section('content')
<div class="biaya-administrasi">
    <h3>Biaya Administrasi Santri Baru</h3></div>
    <table class="table-biaya">
        <tr>
            <th>Uraian</th>
            <th>Biaya</th>
        </tr>
        <tr>
            <td>Uang Pendaftaran</td>
            <td>Rp. 200.000</td>
        </tr>
        <tr>
            <td>Uang Organisasi Santri 1 Tahun (Pondok)</td>
            <td>Rp. 200.000</td>
        </tr>
        <tr>
            <td>Uang Meja dan Kursi (Pondok)</td>
            <td>Rp. 500.000</td>
        </tr>
         <tr>
            <td>Dana Wakaf Masjid Jami' dll (Pondok)</td>
            <td>Rp. 1.700.000</td>
        </tr>
         <tr>
            <td>Almari + Kasur  (Pribadi)</td>
            <td>Rp. 1.000.000</td>
        </tr>
         <tr>
            <td>Uang Iura Makan (Pondok) Bulan Juli</td>
            <td>Rp. 345.000</td>
        </tr>
         <tr>
            <td>Uang Asrama,, Air, Listrik dll (Pondok) Bulan Juli</td>
            <td>Rp. 350.000</td>
        </tr>
         <tr>
            <td>Map Raport</td>
            <td>Rp. 50.000</td>
        </tr>
          <tr>
            <td>Majalah Al-Azhar & Wardah</td>
            <td>Rp. 100.000</td>
        </tr>
          <tr>
            <td>Cuci Pakain Laundry (Pribadi) Perbulan</td>
            <td>Rp. 90.000</td>
        </tr>
          <tr>
            <td>Pekan Perkenalan (Ta'ruf)</td>
            <td>Rp. 90.000</td>
        </tr>
          <tr>
            <td>Paket Kitab Pondok & Umum MTs</td>
            <td>Rp. 1.200.000</td>
        </tr>
        <tr>
            <td>Paket Kitab Pondok & Umum SMA</td>
            <td>Rp. 600.000</td>
        </tr>
         <tr>
            <th>Jumlah MTs</th>
            <th>Rp. 6.025.000</th>
        </tr>
        <tfoot>
         <tr>
            <th>Jumlah SMA</th>
            <th>Rp. 5.451.000</th>
        </tr>
</tfoot>
        <!-- Anda bisa menambahkan baris-baris lain di sini -->
    </table>

    <div class="biaya-administrasi">
    <h3>Seragam Santri Baru Putra </h3></div>
    <table class="table-biaya">
        <tr>
            <th>Uraian</th>
            <th>Biaya</th>
        </tr>
        <tr>
            <td>Seragam Pramuka</td>
            <td>Rp. 170.000</td>
        </tr>
        <tr>
            <td>Seragam Hitam Putih</td>
            <td>Rp. 175.000</td>
        </tr>
        <tr>
            <td>Baju Koko</td>
            <td>Rp. 180.000</td>
        </tr>
         <tr>
            <td>Seragam Olahraga</td>
            <td>Rp. 175.000</td>
        </tr>
        <tr>
            <td>Seragam Silat </td>
            <td>Rp. 175.000</td>
        </tr>
        <tr>
            <th>JUMLAH</th>
            <th>Rp. 875.000</th>
        </tr>
        </table>
         <div class="biaya-administrasi">
    <h3>Seragam Santri Baru Putri </h3></div>
    <table class="table-biaya">
        <tr>
            <th>Uraian</th>
            <th>Biaya</th>
        </tr>
        <tr>
            <td>Seragam Pramuka</td>
            <td>Rp. 215.000</td>
        </tr>
        <tr>
            <td>Seragam Hitam Putih</td>
            <td>Rp. 215.000</td>
        </tr>
        <tr>
            <td>Baju Koko</td>
            <td>Rp. 195.000</td>
        </tr>
         <tr>
            <td>Seragam Olahraga</td>
            <td>Rp. 175.000</td>
        </tr>
        <tr>
            <td>Seragam Silat </td>
            <td>Rp. 175.000</td>
        </tr>
        <tr>
            <th>JUMLAH</th>
            <th>Rp. 975.000</th>
        </tr>
        </table>
    <div class="biaya-administrasi">
         <h3>Iuran Bulanan </h3></div>
    <table class="table-biaya">
        <tr>
            <th>Uraian</th>
            <th>Biaya</th>
        </tr>
        <tr>
            <td>Uang Makan</td>
            <td>Rp. 350.000</td>
        </tr>
        <tr>
            <td>Asrama, Air, Listrik dll</td>
            <td>Rp. 3455.000</td>
        </tr>
            <th>JUMLAH</th>
            <th>Rp. 695.000</th>
        </tr>
        </table>
<div class="biaya-administrasi">
         <h3>Total Keseluruhan Biaya Masuk MTs </h3></div>
    <table class="table-biaya">
        <tr>
            <th>Tingkat SMA</th>
            <th>Biaya</th>
        </tr>
        <tr>
            <td>SMA Darel Azhar PA</td>
            <td>Rp. 6.330.000</td>
        </tr>
        <tr>
            <td>SMA Darel Azhar</td>
            <td>Rp. 6.430.000</td>
        </table>
<div class="biaya-administrasi">
        <h3>Total Keseluruhan Biaya Masuk SMA </h3></div>
    <table class="table-biaya">
        <tr>
            <th>Tingkat </th>
            <th>Biaya</th>
        </tr>
        <tr>
            <td>MTs Darel Azhar PA</td>
            <td>Rp. 6.900.000</td>
        </tr>
        <tr>
            <td>MTs Darel Azhar</td>
            <td>Rp. 7.000.000</td>
       
        </table>
</div>
</div>
@endsection
