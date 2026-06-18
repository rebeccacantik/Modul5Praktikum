<!DOCTYPE html>
<html>

<head>
    <title>Data Nilai Mahasiswa</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">

        <h2>Data Nilai Mahasiswa</h2>

        <div class="card">
            <div class="card-body">

                <h4>Nama Mahasiswa : {{ $mahasiswa->nama }}</h4>
                <h5>NIM : {{ $mahasiswa->nim }}</h5>

                <hr>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mata Kuliah</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($mahasiswa->nilai as $key => $nilai)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $nilai->matakuliah->nama }}</td>
                            <td>{{ $nilai->nilai }}</td>
                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</body>

</html>