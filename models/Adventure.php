<?php
class Adventure {

    public function getMountains() {
        return [
            ["nama" => "Gunung Budeg", "gambar" => "budeg.jpg"],
            ["nama" => "Gunung Kelud", "gambar" => "kelud.jpg"],
            ["nama" => "Gunung Wilis", "gambar" => "wilis.jpg"],
            ["nama" => "Pegat", "gambar" => "pegat.jpg"],
            ["nama" => "Puncak Kayangan", "gambar" => "kayangan.jpg"],
            ["nama" => "Puncak Slurup", "gambar" => "slurup.jpg"]
        ];
    }

    public function getHills() {
        return [
            ["nama" => "Bukit Lemparan", "gambar" => "lemparan.jpg"],
            ["nama" => "Bukit Cemenung", "gambar" => "cemenung.png"],
            ["nama" => "Bukit Gedhe", "gambar" => "gedhe.jpg"],
            ["nama" => "Bukit Gamping", "gambar" => "gamping.jpg"]
        ];
    }

    public function getBeaches() {
        return [
            ["nama" => "Pantai Dlodo", "gambar" => "dlodo.webp"],
            ["nama" => "Pantai Sine", "gambar" => "sine.jpg.webp"],
            ["nama" => "Pantai Prigi", "gambar" => "prigi.jpg"],
            ["nama" => "Pantai Tambak Rejo", "gambar" => "tambakrejo.jpg"],
            ["nama" => "Pantai Blambangan", "gambar" => "blambangan.jpg"],
            ["nama" => "Pantai Pasir Putih", "gambar" => "pasirputih.webp"],
            ["nama" => "Pantai Gemah", "gambar" => "gemah.webp"]
        ];
    }

    public function getWaterfalls() {
        return [
            ["nama" => "Alam Kandung", "gambar" => "kandung.webp"],
            ["nama" => "Pacet", "gambar" => "pacet.jpeg"],
            ["nama" => "Jurang Senggani", "gambar" => "jurangsenggani.webp"],
            ["nama" => "Sirah Kencong", "gambar" => "kencong.jpeg"]
        ];
    }

    public function getGallery() {
        return [
            "akuh.jpeg",
            "akuh1.jpeg",
            "akuh2.jpeg",
            "akuh3.jpeg",
            "akuh4.jpeg",
            "akuh5.jpeg"
        ];
    }
}