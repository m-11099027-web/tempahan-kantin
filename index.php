<html>
    <head>
        <title>Tempahan Makanan Kantin</title>

        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="Box">
        <h1>Tempahan Makanan Kantin</h1>

        <form method="POST" action="simpan_tempahan.php">
        
        <div class="form-row">
           Nama:
            <input type="text" id="nama" name="nama">
        </div>
        <div class="form-row">
            Menu:
            <select name="menu">
            <option>Nasi Lemak</option>
            <option>Roti Canai</option>
        </select><br>
        </div>
        <button  type="submit">Tempah</button>
        </form>
        </div>
    </body>
</html>