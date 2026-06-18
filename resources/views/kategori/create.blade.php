@include('layout.header')
    <h3>Buat Kategori</h3>
    <form action="{{ route('kategori.store')}}" method="POST">
    @csrf
    <div class="form-group">
    <label for="">Nama Kategori:</label>
     <input type="text" name="nama_kategori" id="">
    </div>
   <button type="submit" class="nama_kategori">Submit</button>
</form>
@include('layout.footer') 