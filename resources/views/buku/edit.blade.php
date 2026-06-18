@include('layout.header')
    <h3>edit Buku</h3>
    <form action="{{ route('buku.update',$buku->id) }}" method="POST">
    @csrf
    @method('PUT')
   <div class="form-group">
    <label for="">Judul Buku:</label>
     <input type="text" name="judul" id="" value="{{ $buku->judul }}">
    </div>
        <div class="form-group">
    <label for="">Pengarang:</label>
     <input type="text" name="pengarang" id=""  value="{{ $buku->pengarang }}" > 
    </div>
        <div class="form-group">
    <label for="">Tahun Terbit:</label>
    <input name="tahun_terbit" id="" value="{{ $buku->tahun_terbit }}" > 
    <div class="form-group"></div>
     <label for="">Penerbit</label>
     <input type="text" name="judul" id="" placeholder="Masukkan judul buku">
     <select name="penerbit_id" id="">
        @foreach($penerbit as $p) 
         <option value="{{ $p->id }}"{{ ($p->id == $buku->penerbit_id) ? 'selected':'' }}>{{  $p->nama_penerbit }}</option>   
        @endforeach
     </select>
</div>
 <div class="form-group"></div>
     <label for="">Kategori</label>
     <input type="text" name="judul" id="" placeholder="Masukkan judul buku">
     <select name="kategori_id" id="">
        @foreach($kategori as $k) 
         <option value="{{ $p->id }}"{{ ($k->id == $buku->kategori_id) ? 'selected':'' }}>{{  $p->nama_penerbit }}</option>   
     </select>
</div>
  <button type="text" class="tombol">Submit</button>
</form>
@include('layout.footer')