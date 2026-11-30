
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Berita</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 30px 20px;
            margin: 0;
            background: #f0f2f5;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
        }

        form {
            max-width: 650px;
            margin: 20px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h3 {
            color: #2c3e50;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
            margin-top: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #444;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin: 0 0 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus,
        textarea:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            display: block;
            color: #e53935;
            font-size: 13px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            background: #4CAF50;
            color: white;
            padding: 13px;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #388e3c;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            form {
                padding: 20px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>

    <script>
        function validateForm() {
            const jumlahBerita = 2;
            let isValid = true;

            for (let i = 1; i <= jumlahBerita; i++) {
                const judul = document.getElementById('judul_' + i);
                const konten = document.getElementById('konten_' + i);

                const eJ = document.getElementById('error_judul_' + i);
                const eK = document.getElementById('error_konten_' + i);

                if (judul.value.trim() === "") {
                    eJ.textContent = "Judul berita tidak boleh kosong.";
                    isValid = false;
                } else {
                    eJ.textContent = "";
                }

                if (konten.value.trim() === "") {
                    eK.textContent = "Konten berita tidak boleh kosong.";
                    isValid = false;
                } else {
                    eK.textContent = "";
                }
            }

            return isValid;
        }
    </script>
</head>

<body>

    <h1>Form Pengisian Berita</h1>

    <form action="proses_berita.php" method="post"
        onsubmit="return validateForm();">

        <?php
        $jumlahBerita = 2;

        for ($i = 1; $i <= $jumlahBerita; $i++) {

            echo "<h3>Berita $i</h3>";

            echo "<label for='judul_$i'>Judul Berita:</label>";

            echo "<input type='text' id='judul_$i' name='judul[]'>";

            echo "<span id='error_judul_$i' class='error'></span>";

            echo "<label for='konten_$i'>Isi Berita:</label>";

            echo "<textarea id='konten_$i' name='konten[]'
                rows='4'></textarea>";

            echo "<span id='error_konten_$i' class='error'></span>";
        }
        ?>

        <button type="submit">Kirim Berita</button>

    </form>

</body>
</html>
