@include('layout.header')
    <h3>Detail Buku</h3>
    <a href="{{route('buku.create') }}" class="tombol">Tambah</a>
    <table>
        <tbody>
            <tr>
                <td width="150px">Judul Buku</td>
                <td width="2px">:</td>    
                <td>{{ $buku->judul }}</td>
 
            </tr>
            <tr>
                <td >pengarang</td>
                <td >:</td>    
                <td>{{ $buku->pengarang }}</td>
 
            </tr>
             <tr>
                <td >Tahun terbit</td>
                <td >:</td>    
                <td>{{ $buku->tahun terbit }}</td>
 
            </tr>
             <tr>
                <td >Penerbit</td>
                <td >:</td>    
                <td>{{ $buku->nama_penerbit }}</td>
 
            </tr>
             <tr>
                <td >Kategori</td>
                <td >:</td>    
                <td>{{ $buku->kategori->nama_kategori }}</td>
 
             </tr>
        </tbody>
    </table>
@include('layout.footer') 