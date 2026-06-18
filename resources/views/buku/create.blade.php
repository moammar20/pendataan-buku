@include('layout.header')
    <h3>Buat Buku</h3>
    <form action="{{ route('buku.store')}}" method="POST">
    @csrf
    <div class="form-group">
    <label for="">Judul Buku:</label>
     <input type="text" name="judul" id="" placeholder="Masukkan judul buku">
    </div>
        <div class="form-group">
    <label for="">Pengarang:</label>
     <input type="text" name="pengarang" id="" placeholder="Masukkan nama pengarang">
    </div>
        <div class="form-group">
    <label for="">Tahun Terbit:</label>
    <input name="tahun_terbit" id="" aria-placeholder="Masukkan tahun terbit">
    </div>
    <div class="form-group"></div>
     <label for="">Penerbit</label>
     <input type="text" name="judul" id="" placeholder="Masukkan judul buku">
     <select name="penerbit_id" id="">
        @foreach($penerbit as $p) 
         <option value="{{ $p->id }}">{{  $p->nama_penerbit }}</option>   
        @endforeach
     </select>
</div>
 <div class="form-group"></div>
     <label for="">Kategori</label>
     <input type="text" name="judul" id="" placeholder="Masukkan judul buku">
     <select name="kategori_id" id="">
        @foreach($kategori as $k) 
         <option value="{{ $p->id }}">{{  $p->nama_kategori }}</option>   
        @endforeach
     </select>
</div>
  <button type="text" class="tombol">Submit</button>
</form>
@include('layout.footer') 