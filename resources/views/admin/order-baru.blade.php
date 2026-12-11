@extends('layouts.app')

@section('title', 'Order langsung')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/order.css') }}" />
@endpush

@section('content')
<main class="isi">
  <form action="{{ route('admin.order.store') }}" method="post" data-kunci>
    @csrf
    <section class="form-order">
      @if ($errors->any())
        <div class="kabar kabar-galat" role="alert" tabindex="-1" data-fokus-galat>
          <p class="kabar-judul">Pesanan belum tersimpan. Perbaiki yang berikut:</p>
          <ul>
            @foreach ($errors->messages() as $kolom => $pesan)
              <li><a href="#{{ $kolom }}">{{ $pesan[0] }}</a></li>
            @endforeach
          </ul>
        </div>
      @endif

      <h1>Order langsung</h1>
      <p class="keterangan">Untuk pelanggan yang datang ke tempat.</p>

      <div class="bagian-layanan" role="radiogroup" aria-label="Pilih layanan">
        @foreach ($layanan as $item)
          <div class="jenis-layanan">
            <input type="radio" name="layanan" id="{{ $item['id'] }}" value="{{ $item['nama'] }}" required
                   @checked(old('layanan') === $item['nama']) />
            <label for="{{ $item['id'] }}">
              <img class="ikon-layanan" src="{{ asset('img/'.$item['gambar']) }}" alt="" width="80" height="80" />
              <span class="info-layanan">
                <span class="nama">{{ $item['nama'] }}</span>
                <span class="harga">Rp{{ number_format($item['harga'], 0, ',', '.') }} / {{ $item['satuan'] }}</span>
              </span>
            </label>
          </div>
        @endforeach
      </div>

      <div class="bagian-form">
        <h2>Data pelanggan</h2>
        <div class="baris-form">
          <div class="grup-form">
            <label for="nama">Nama lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required />
          </div>
          <div class="grup-form">
            <label for="telepon">Nomor WhatsApp</label>
            <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" required
                   inputmode="tel" placeholder="08xxxxxxxxxx" />
          </div>
        </div>

        <div class="grup-form">
          <label for="total_berat">Berat / jumlah cucian</label>
          <input type="number" id="total_berat" name="total_berat" value="{{ old('total_berat') }}"
                 min="1" required inputmode="numeric" />
        </div>
      </div>

      <div class="bagian-form">
        <h2>Cucian selesai nanti</h2>
        <fieldset class="pilihan-ambil">
          <legend class="sr-only">Cara cucian sampai ke pelanggan</legend>
          <label><input type="radio" name="metode_ambil" value="ambil" required @checked(old('metode_ambil') === 'ambil')> Diambil sendiri</label>
          <label><input type="radio" name="metode_ambil" value="antar" @checked(old('metode_ambil') === 'antar')> Diantar</label>
        </fieldset>

        <div class="grup-form" id="grup-alamat" hidden>
          <label for="alamat">Alamat antar</label>
          <textarea id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
          <p class="petunjuk">
            Ongkir Rp{{ number_format($ongkir, 0, ',', '.') }}, gratis untuk alamat di {{ $areaGratis }}.
            Pelanggan harus sudah punya akun. Kalau belum, minta ia daftar dulu.
          </p>
        </div>

        <div class="grup-form">
          <label for="catatan">Catatan <span class="opsional">(boleh dikosongkan)</span></label>
          <textarea id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
        </div>
      </div>

      <button type="submit" class="tombol tombol-utama tombol-blok" data-teks-proses="Menyimpan...">Simpan pesanan</button>
    </section>
  </form>
</main>
@endsection

@push('scripts')
<script>
  // Alamat hanya muncul kalau pilihannya "Diantar". Tanpa JavaScript, kolom tetap tampil.
  (function () {
    var grup = document.getElementById('grup-alamat');
    var radios = document.querySelectorAll('input[name="metode_ambil"]');
    function atur() {
      var antar = document.querySelector('input[name="metode_ambil"]:checked');
      grup.hidden = !(antar && antar.value === 'antar');
    }
    radios.forEach(function (r) { r.addEventListener('change', atur); });
    atur();
  })();
</script>
@endpush