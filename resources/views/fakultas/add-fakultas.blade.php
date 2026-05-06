<x-layout>
    <from action="/fakultas"method="POST">
        @csrf
        <div class ="from_group">
            <input 
            name ="nama_fakultas"
            type ="text"
            placeholder="nama fakultas"
            class= "from-control" >

        </div>
        <div class ="from_group">
            <input 
            name ="nama_dekan"
            type ="text"
            placeholder="nama dekan"
            class= "from-control" >

        </div>
        <button type = "submit"class="btn btn-primary" >
            Simpan
        </button>
</x-layout>