@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('title', 'Profil Pimpinan')

@section('content')

<div class="about-wrapper">
    <h1>Profil Pimpinan</h1>

    {{-- BLOK 1: FOTO KIRI --}}
    <div class="two-column">
        <img src="{{ asset('images/mudir.png') }}" alt="Pimpinan">

        <div>
            <h3>DR. KH. Ikhwan Hadiyyin, MM</h3>
            <p>
                Lahir di Ponorogo Jawa Timur pada tanggal 13 Mei 1960, Ibunya bernama Hj. Siti Muntamah seorang ibu rumah tangga yang aktif di berbagai organisasi kemasyarakatan; sedangkan ayahnya bernama Abdullah Sadjad seorang guru ngaji di masjid Nedo Besari dan guru SDN semenjak zaman Jepang sampai orde baru. Beliau adalah Pimpinan Ponpes Modern Darel Azhar Komplek Pendidikan MC Timur Rangkasbitung, Lebak – Banten, memiliki Istri bernama Dra. Hj. Ade E. Nurjanah, Ustadah dan Pengasuh Santri Putri PPM Darel Azhar. Dikaruniai tiga anak Hj. Raisa Matina, S.Pd.I alumni ISID Gontor yang bersuamikan DR.H. Dayu M. Hidayatullah, Lc,MA.  yang telah menyelesaikan studi di Madinah, Zaky El-Bistomy KMI Darel Azhar yang telah menyelasikan S1 nya di UIN Syarif hidayatullah Jakarta dan sekarang sedang study S2 di UIN Sultan Maulana Hasanudin Banten, dan M. Dhany Reformasi yang telah meneyelesaikan studynya di Al-Azhar Kairo Mesir. Mempunya istri yang Bernama Rika Sadya, LC.


            </p>
            <p>
                Pendidikan yang pernah ditempuh dimulai dari TK Ai’syiyah Gontor, Madrasah Diniyah Muhammadiyah TIM Mambil, SDN, KMI, Sarjana Muda, semuanya ditempuh di Gontor, Doktoral IAIN Serang, S2 STIE Institut Pengembangan Wirausaha Jakarta jurusan SDM dan S3 UIKA Bogor. Selain itu penulis juga mengikuti berbagai pendidikan dan latihan yang dilaksanakan di berbagai perguruan tinggi, organisasi kemahasiswaan, organisasi pondok pesantren, NGO, pelatihan dakwah, pelatihan perkoperasian, pernah mengikuti studi komperatif pendidikan di Jepang selama setengah bulan.
            </P>
        </div>
    </div>
</div>

    
    {{-- BLOK 2: TEKS KIRI, FOTO KANAN --}}
   <div class="two-column reverse">
        <img src="{{ asset('images/mudir 2.jpeg') }}" alt="Pimpinan">

        <div>
            <p>
               Adapun pengalaman organisasi yang pernah diemban yaitu; Ketua Umum ICMI Kab. Lebak, Ketua Umum Forum Multisteak Holder (FMS) Kab. Lebak, Penasihat MUI Kab. Lebak, Ketua IPSI Kab. Lebak, Pengurus DDII Kab. Lebak, Dewan Kurator FKPM Kab. Lebak, Pengurus Dewan Pendidikan Kab. Lebak, penasehat BAZDA Lebak, penasehat Forum Gerakan Maghrib Mengaji Lebak, Pengurus MUI Prop. Banten, Ketua Presidium FSPP Prop. Banten, Wakil Ketua IKPM Prop. Banten, Ketua Bidang Kerohanian IPSI Prop. Banten, Ketua ICMI Prop. Banten. Anggota Senat IAIN Sultan Maulana Hasanuddin Serang Banten.
            </p>
            <P>Dr. KH. Ikhwan Hadiyiin, MM juga pernah mengajar di KMI Gontor selama 5 ½ tahun, pengajar Madrasah Diniyah TIM Mambil, pendiri dan pengajar SMP Muhammadiyah 7 Ponorogo, pendiri dan pengajar SMP Ma’arif 6 Ponorogo, mengajar di Ponpes Darunnajah Jakarta, Ponpes Darel Qolam Jayanti Tangerang, PPM Darel Istiqomah Serang, Ponpes Alkhairiyyah Citangkil, Ponpes Alkhairiyyah Tegal Buntu Cilegon, PPM Alhasimiyah Cilegon, PPM Ass’adah Pasir Manggu, PPM Al-Mizan Rangkasbitung, Madrasah Aliyah Wasfal Rangkasbitung, dosen IAIN Sultan Maulana Hasanuddin Serang Banten, dosen La Tansa Mashiro Rangkasbitung, dosen AKBID Negeri Rangkasbitung, dosen Wasfal Rangkasbitung, dosen ad Da’wah Rangkasbitung. Sekarang sedang konsen menjadi khodimul ma’had di ponpes modern Darel Azhar, Rangkabitung, dan sedang merintis dan mendirikan perguruan tinggi Sekolah Tinggi Agama Islam Darel Azhar (STAIDAZ) Rangkasbitung.</P>
        </div>
    </div>

</div>

@endsection