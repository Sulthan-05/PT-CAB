
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title><?= html_escape($judul); ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        @media (min-width: 1024px) {
            html,
            body {
                height: 100%;
                overflow: hidden;
            }
        }

        .login-panel {
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            .login-panel {
                height: 100vh;
                min-height: 0;
                overflow: hidden;
            }

            .login-form-side {
                height: 100%;
                overflow-y: auto;
            }

            .login-image-side {
                height: 100%;
                min-height: 0;
            }
        }
    </style>
</head>

<body>

    <div class="login-panel w-full flex flex-col lg:flex-row bg-white">

        <!-- FORM LOGIN -->
        <div class="login-form-side w-full lg:w-1/2 flex items-center justify-center px-6 py-8 lg:px-12 lg:py-5">

            <div class="w-full max-w-md">

                <!-- LOGO DAN JUDUL -->
                <div class="text-center mb-6 lg:mb-5">

                    <img
                        src="<?= base_url('assets/images/logo-cab.webp'); ?>"
                        alt="Logo PT CAB"
                        class="w-32 h-32 lg:w-28 lg:h-28 object-contain mx-auto mb-3">

                    <h1 class="text-3xl font-extrabold text-gray-900">
                        Selamat Datang
                    </h1>

                    <p class="text-gray-500 mt-2 leading-relaxed">
                        Silakan login untuk masuk ke halaman pengelolaan website PT CAB.
                    </p>

                </div>

                <!-- ALERT -->
                <?= $this->session->flashdata('alert'); ?>

                <!-- FORM -->
                <form action="<?= base_url('auth/login'); ?>" method="POST" class="space-y-4">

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
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition">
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
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition">
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 rounded-lg bg-blue-800 hover:bg-blue-900 text-white font-semibold transition duration-200 shadow-md">
                        Login
                    </button>

                </form>

                <!-- COPYRIGHT -->
                <p class="text-center text-xs text-gray-400 mt-6 lg:mt-5">
                    &copy; <?= date('Y'); ?> PT Citra Abadi Bermartabat
                </p>

            </div>
        </div>

        <!-- FOTO PABRIK -->
        <div class="login-image-side hidden lg:block lg:w-1/2 relative overflow-hidden">

            <img
                src="<?= base_url('assets/images/pabrik-cab.webp'); ?>"
                alt="Gedung Pabrik PT CAB"
                class="absolute inset-0 w-full h-full object-cover">

            <!-- OVERLAY -->
            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/90 via-blue-900/40 to-transparent"></div>

            <!-- INFORMASI PERUSAHAAN -->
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
