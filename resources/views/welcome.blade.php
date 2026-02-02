<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Layanan Lapor Cepat</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap Icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
        <!-- SimpleLightbox plugin CSS-->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
         <link href="{{ asset ('landing-page/css/styles.css')}}" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="#page-top">LAPOR CEPAT</a>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
      <div class="collapse navbar-collapse d-flex justify-content-end" id="navbarResponsive">
    <ul class="navbar-nav my-2 my-lg-0">
        <li class="nav-item"><a class="nav-link" href="#Tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="#Chat-Bot">Chat-Bot</a></li>
        <li class="nav-item"><a class="nav-link" href="#Berita">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="#Hubungi">Hubungi</a></li>
    </ul>
    <a class="btn btn-primary btn-sm ms-3" href="/login">Login</a>
</div>


    </div>
</nav>


        <!-- Masthead-->
        <header class="masthead">
            <div class="container px-4 px-lg-5 h-100">
                <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center">
                    <div class="col-lg-8 align-self-end">
                        <h1 class="text-white font-weight-bold">Layanan Pelaporan Jaringan Kabupaten Samosir</h1>
                        <hr class="divider" />
                    </div>
                    <div class="col-lg-8 align-self-baseline">
                        <p class="text-white-75 mb-5">“Selamat datang di Layanan Pelaporan Jaringan Kabupaten Samosir. Sistem ini memudahkan masyarakat dan instansi dalam melaporkan serta memantau permasalahan jaringan secara cepat, transparan, dan terintegrasi dengan Dinas Kominfo Kabupaten Samosir.”</p>
                        <a class="btn btn-primary btn-xl" href="#Chat-Bot">Tanya Chat-Bot</a>
                    </div>
                </div>
            </div>
        </header>
       <!-- Tentang -->
<section class="page-section bg-primary" id="Tentang">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-10 text-center">
                <h2 class="text-white mt-0">Tentang Lapor Cepat</h2>
                <hr class="divider divider-light" />
                <p class="text-white-75 mb-4" style="font-size: 18px;">
                    <strong>Lapor Cepat</strong> adalah sebuah platform yang memudahkan masyarakat dalam 
                    melaporkan dan memantau gangguan jaringan dengan cepat dan efisien. 
                    Kami hadir untuk memberikan solusi praktis atas kendala internet seperti 
                    <em>jaringan lelet, koneksi putus-putus, atau internet mati</em>. 
                    Dengan sistem yang sederhana dan mudah digunakan, laporan Anda akan diteruskan 
                    kepada pihak teknis sehingga masalah dapat segera ditangani.
                </p>
                <p class="text-white-75 mb-4" style="font-size: 18px;">
                    Melalui fitur <strong>Chat-Bot</strong>  
                    pengguna juga bisa langsung menemukan panduan perbaikan cepat 
                    sebelum menunggu tindak lanjut tim teknis. 
                    Tujuan kami adalah memastikan Anda tetap terhubung tanpa hambatan.
                </p>
                <a class="btn btn-light btn-xl" href="#Chat-Bot">Coba Layanan</a>
            </div>
        </div>
    </div>
</section>

        <!-- Chat-Bot-->
       <!-- Chat-Bot -->
<section class="page-section" id="Chat-Bot">
    <div class="container px-4 px-lg-5">
        <h2 class="text-center mt-0">Chat-Bot Lapor Cepat</h2>
        <hr class="divider" />

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg rounded-3">
                    <div class="card-header bg-primary text-white text-center">
                        Asisten Virtual - Perbaikan Jaringan
                    </div>
                    <div class="card-body" style="height: 400px; overflow-y: auto;" id="chatBox">
                        <!-- Chat messages akan muncul di sini -->
                        <div class="text-muted small text-center mb-2">Bot: Halo! Saya bisa bantu cek masalah jaringanmu. Apa kendala yang kamu alami?</div>
                    </div>
                    <div class="card-footer">
                        <div class="input-group">
                            <input type="text" id="userInput" class="form-control" placeholder="Ketik pesan..." />
                            <button class="btn btn-primary" id="sendBtn">Kirim</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Script Chatbot -->
<script>
    const chatBox = document.getElementById('chatBox');
    const userInput = document.getElementById('userInput');
    const sendBtn = document.getElementById('sendBtn');

    // Daftar jawaban bot (rule-based sederhana)
    const botReplies = {
        "internet mati": "Coba restart modem/router selama 5 menit, lalu nyalakan kembali.",
        "lambat": "Pastikan tidak ada aplikasi yang sedang download besar. Apakah sudah cek kecepatan internet?",
        "putus-putus": "Periksa kabel jaringan dan posisi modem. Apakah lampu indikator normal?",
        "tidak konek": "Coba matikan lalu hidupkan kembali WiFi di perangkat Anda.",
        "default": "Mohon jelaskan masalah jaringan Anda lebih detail (contoh: internet mati, lambat, putus-putus)."
    };

    // Fungsi kirim pesan
    function sendMessage() {
        let message = userInput.value.trim();
        if(message === "") return;

        // tampilkan pesan user
        chatBox.innerHTML += `<div class="text-end mb-2"><span class="badge bg-secondary">${message}</span></div>`;
        userInput.value = "";

        // respon bot
        setTimeout(() => {
            let reply = "default";
            for(let key in botReplies) {
                if(message.toLowerCase().includes(key)) {
                    reply = key;
                    break;
                }
            }
            chatBox.innerHTML += `<div class="text-start mb-2"><span class="badge bg-primary">Bot: ${botReplies[reply]}</span></div>`;
            chatBox.scrollTop = chatBox.scrollHeight;
        }, 500);
    }

    // tombol & enter
    sendBtn.addEventListener("click", sendMessage);
    userInput.addEventListener("keypress", function(e) {
        if(e.key === "Enter") sendMessage();
    });
</script>

<!-- Berita -->
<div id="Berita" class="container-fluid py-5">
    <div class="row g-4">
        <!-- Item 1 -->
        <div class="col-lg-4 col-sm-6">
            <img src="{{ asset('landing-page/assets/img/portfolio/thumbnails/1.jpg') }}" 
                 alt="Berita 1" 
                 class="img-fluid rounded shadow berita-item" 
                 data-bs-toggle="modal" 
                 data-bs-target="#beritaModal1" 
                 style="cursor:pointer;">
        </div>

        <!-- Item 2 -->
        <div class="col-lg-4 col-sm-6">
            <img src="{{ asset('landing-page/assets/img/portfolio/thumbnails/2.jpg') }}" 
                 alt="Berita 2" 
                 class="img-fluid rounded shadow berita-item" 
                 data-bs-toggle="modal" 
                 data-bs-target="#beritaModal2" 
                 style="cursor:pointer;">
        </div>

        <!-- Item 3 -->
        <div class="col-lg-4 col-sm-6">
            <img src="{{ asset('landing-page/assets/img/portfolio/thumbnails/3.jpg') }}" 
                 alt="Berita 3" 
                 class="img-fluid rounded shadow berita-item" 
                 data-bs-toggle="modal" 
                 data-bs-target="#beritaModal3" 
                 style="cursor:pointer;">
        </div>

        <!-- Item 4 -->
        <div class="col-lg-4 col-sm-6">
            <img src="{{ asset('landing-page/assets/img/portfolio/thumbnails/4.jpg') }}" 
                 alt="Berita 4" 
                 class="img-fluid rounded shadow berita-item" 
                 data-bs-toggle="modal" 
                 data-bs-target="#beritaModal4" 
                 style="cursor:pointer;">
        </div>

        <!-- Item 5 -->
        <div class="col-lg-4 col-sm-6">
            <img src="{{ asset('landing-page/assets/img/portfolio/thumbnails/5.jpg') }}" 
                 alt="Berita 5" 
                 class="img-fluid rounded shadow berita-item" 
                 data-bs-toggle="modal" 
                 data-bs-target="#beritaModal5" 
                 style="cursor:pointer;">
        </div>

        <!-- Item 6 -->
        <div class="col-lg-4 col-sm-6">
            <img src="{{ asset('landing-page/assets/img/portfolio/thumbnails/6.jpg') }}" 
                 alt="Berita 6" 
                 class="img-fluid rounded shadow berita-item" 
                 data-bs-toggle="modal" 
                 data-bs-target="#beritaModal6" 
                 style="cursor:pointer;">
        </div>
    </div>
</div>

<!-- Modal Berita 1 -->
<div class="modal fade" id="beritaModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body d-flex p-0">
                <div class="col-lg-7">
                    <img src="{{ asset('landing-page/assets/img/portfolio/fullsize/1.jpg') }}" 
                         alt="Berita 1" class="img-fluid rounded-start w-100">
                </div>
                <div class="col-lg-5 bg-white p-4 rounded-end">
                    <h5>DISKOMINFO SAMOSIR GELAR PENGUATAN KAPASITAS SUMBER DAYA KOMUNIKASI PUBLIK</h5>
                    <p class="text-muted">Bupati Samosir melalui Kadis Kominfo, Immanuel Sitanggang mengatakan, kegiatan tersebut untuk meningkatkan sumber daya manusia di masing-maisng OPD dalam menyampaikan informasi publik. Memberikan pemahaman bahwa informasi/ kegiatan dari masing-masing OPD harus tersampaikan ke publik, sehingga dapat diketahui masyarakat luas, khususnya masyarakat Samosir.<a class="btn btn-light btn-xl" href="https://samosirkab.go.id/2022/12/13/diskominfo-samosir-gelar-penguatan-kapasitas-sumber-daya-komunikasi-publik/">Baca Selengkapnya..</a> </p>
                    <button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Berita 2 -->
<div class="modal fade" id="beritaModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body d-flex p-0">
                <div class="col-lg-7">
                    <img src="{{ asset('landing-page/assets/img/portfolio/fullsize/2.jpg') }}" 
                         alt="Berita 2" class="img-fluid rounded-start w-100">
                </div>
                <div class="col-lg-5 bg-white p-4 rounded-end">
                    <h5>BERSAMA USKUP AGUNG MEDAN, BUPATI SAMOSIR TEKEN PRASASTI GEREJA KATOLIK STASI KRISTUS RAJA SANGKAL</h5>
                    <p class="text-muted">Turut hadir Anggota DPR RI Komisi XIII Rapidin Simbolon, Ketua DPRD Samosir Nasip Simbolon dan beberapa anggota DPRD lainnya, Kakandepag Tawar Tua Simbolon, Asisten I Tunggul Sinaga, Asisten II Hotraja Sitanggang, pimpinan OPD lainnya, Pastor Paroki Santo Antonio Maria Claret Tomok Oktavianus Tarigan.<a class="btn btn-light btn-xl" href="https://samosirkab.go.id/2025/08/31/bersama-uskup-agung-medan-bupati-samosir-teken-prasasti-gereja-katolik-stasi-kristus-raja-sangkal/">Baca Selengkapnya..</a></p>
                    <button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Berita 3 -->
<div class="modal fade" id="beritaModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body d-flex p-0">
                <div class="col-lg-7">
                    <img src="{{ asset('landing-page/assets/img/portfolio/fullsize/3.jpg') }}" 
                         alt="Berita 3" class="img-fluid rounded-start w-100">
                </div>
                <div class="col-lg-5 bg-white p-4 rounded-end">
                    <h5>Judul Berita 3</h5>
                    <p class="text-muted">Deskripsi singkat mengenai gambar berita 3.</p>
                    <button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Berita 4 -->
<div class="modal fade" id="beritaModal4" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body d-flex p-0">
                <div class="col-lg-7">
                    <img src="{{ asset('landing-page/assets/img/portfolio/fullsize/4.jpg') }}" 
                         alt="Berita 4" class="img-fluid rounded-start w-100">
                </div>
                <div class="col-lg-5 bg-white p-4 rounded-end">
                    <h5>Judul Berita 4</h5>
                    <p class="text-muted">Deskripsi singkat mengenai gambar berita 4.</p>
                    <button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Berita 5 -->
<div class="modal fade" id="beritaModal5" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body d-flex p-0">
                <div class="col-lg-7">
                    <img src="{{ asset('landing-page/assets/img/portfolio/fullsize/5.jpg') }}" 
                         alt="Berita 5" class="img-fluid rounded-start w-100">
                </div>
                <div class="col-lg-5 bg-white p-4 rounded-end">
                    <h5>Judul Berita 5</h5>
                    <p class="text-muted">Deskripsi singkat mengenai gambar berita 5.</p>
                    <button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Berita 6 -->
<div class="modal fade" id="beritaModal6" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body d-flex p-0">
                <div class="col-lg-7">
                    <img src="{{ asset('landing-page/assets/img/portfolio/fullsize/6.jpg') }}" 
                         alt="Berita 6" class="img-fluid rounded-start w-100">
                </div>
                <div class="col-lg-5 bg-white p-4 rounded-end">
                    <h5>Judul Berita 6</h5>
                    <p class="text-muted">Deskripsi singkat mengenai gambar berita 6.</p>
                    <button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS tambahan untuk blur -->
<style>
    .berita-item {
    width: 100%;
    height: 250px; /* atur tinggi sesuai kebutuhan */
    object-fit: cover;
    border-radius: 10px; /* opsional, biar tetap rounded */
}

    .modal-backdrop.show {
        backdrop-filter: blur(6px);
        background-color: rgba(0,0,0,0.4);
    }
</style>


       
       <!-- Hubungi -->
<section class="page-section" id="Hubungi">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-8 col-xl-6 text-center">
                <h2 class="mt-0">Hubungi Kami</h2>
                <hr class="divider" />
                <p class="text-muted mb-5">
                    Punya pertanyaan atau mengalami kendala jaringan?  
                    Silakan kirim pesan melalui form di bawah ini, atau hubungi kami langsung 
                    melalui telepon/WhatsApp untuk respon lebih cepat.
                </p>
            </div>
        </div>

       <!-- Informasi Kontak -->
<div class="row gx-4 gx-lg-5 justify-content-center mb-5">
    <div class="col-lg-6 text-center">
        <h3 class="mb-4">Hubungi Kami</h3>

        <!-- Nomor Telepon -->
        <div class="mb-3">
            <i class="bi bi-telephone-fill text-primary me-2"></i>
            <span>+62 812-3456-7890</span>
        </div>

        <!-- WhatsApp -->
        <div class="mb-3">
            <i class="bi bi-whatsapp text-success me-2"></i>
            <span>+62 812-3456-7890</span>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <i class="bi bi-envelope-fill text-danger me-2"></i>
            <span>info@contoh.com</span>
        </div>

        <!-- Alamat -->
        <div class="mb-3">
            <i class="bi bi-geo-alt-fill text-warning me-2"></i>
            <span>Jl. Merdeka No. 123, Samosir</span>
        </div>
    </div>
</div>


       
</section>

        <!-- Footer-->
        <footer class="bg-light py-5">
            <div class="container px-4 px-lg-5"><div class="small text-center text-muted">Copyright &copy; 2023 - Company Name</div></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- SimpleLightbox plugin JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src=""{{ asset ('landing-page/js/scripts.js')}}"></script>
    </body>
</html>
