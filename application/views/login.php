
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title><?= html_escape($judul); ?></title>
</head>

<body>
    <div class="min-h-screen flex bg-white">

        <!-- FORM LOGIN -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-md">

                <div class="text-center mb-8">
                    <img
                        src="<?= base_url('assets/images/logo-cab.webp'); ?>"
                        alt="Logo PT CAB"
                        class="w-40 h-40 object-contain mx-auto mb-5">

                    <h1 class="text-3xl font-extrabold text-gray-900">
                        Selamat Datang
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Silakan login untuk masuk ke halaman pengelolaan website PT CAB.
                    </p>
                </div>

                <?= $this->session->flashdata('alert'); ?>

                <form action="<?= base_url('auth/login'); ?>" method="POST" class="space-y-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            required
                            autocomplete="username"
                            placeholder="Masukkan username"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent">
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 rounded-lg bg-blue-800 hover:bg-blue-900 text-white font-semibold transition duration-200 shadow-md">
                        Login
                    </button>

                </form>

                <p class="text-center text-xs text-gray-400 mt-8">
                    &copy; <?= date('Y'); ?> PT Citra Abadi Bermartabat
                </p>

            </div>
        </div>

        <!-- FOTO PABRIK -->
        <div class="hidden lg:block lg:w-1/2 relative">
            <img
                src="<?= base_url('assets/images/pabrik-cab.webp'); ?>"
                alt="Gedung Pabrik PT CAB"
                class="absolute inset-0 w-full h-full object-cover">

            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/90 via-blue-900/40 to-transparent"></div>

            <div class="absolute bottom-0 left-0 right-0 p-12 text-white">
                <span class="inline-block px-4 py-2 rounded-full bg-yellow-400 text-blue-950 text-sm font-bold mb-5">
                    PT CITRA ABADI BERMARTABAT
                </span>

                <h2 class="text-4xl font-extrabold leading-tight mb-4">
                    Kualitas Beras,
                    <br>
                    Komitmen Terbaik.
                </h2>

                <p class="text-blue-100 leading-relaxed max-w-lg">
                    Menghadirkan produk beras berkualitas melalui proses pengolahan
                    dan pengelolaan yang profesional.
                </p>
            </div>
        </div>

    </div>
</body>
</html>
