
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title><?= html_escape($judul); ?></title>
    <link rel="icon" type="image/webp" href="<?= base_url('assets/images/logo-cab.webp'); ?>">
    <link rel="shortcut icon" type="image/webp" href="<?= base_url('assets/images/logo-cab.webp'); ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/images/logo-cab.webp'); ?>">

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

        .login-form-side {
            background-color: #f8fafc;
            background-image:
                radial-gradient(circle at 12% 14%, rgba(251, 191, 36, .14), transparent 36%),
                radial-gradient(circle at 88% 86%, rgba(13, 71, 161, .10), transparent 40%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='%230A2F6C' fill-opacity='.08'%3E%3Cellipse cx='18' cy='18' rx='2.2' ry='6.2' transform='rotate(28 18 18)'/%3E%3Cellipse cx='62' cy='24' rx='2.1' ry='5.8' transform='rotate(-35 62 24)'/%3E%3Cellipse cx='38' cy='54' rx='2.2' ry='6' transform='rotate(52 38 54)'/%3E%3Cellipse cx='78' cy='72' rx='2.2' ry='6.2' transform='rotate(-18 78 72)'/%3E%3Cellipse cx='16' cy='78' rx='2' ry='5.5' transform='rotate(-58 16 78)'/%3E%3C/g%3E%3Cg fill='%23D99A0B' fill-opacity='.13'%3E%3Cellipse cx='44' cy='14' rx='1.9' ry='5.4' transform='rotate(-22 44 14)'/%3E%3Cellipse cx='82' cy='40' rx='2' ry='5.6' transform='rotate(40 82 40)'/%3E%3Cellipse cx='58' cy='82' rx='1.9' ry='5.4' transform='rotate(15 58 82)'/%3E%3Cellipse cx='12' cy='46' rx='1.8' ry='5.2' transform='rotate(68 12 46)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: auto, auto, 96px 96px;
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
                        style="mix-blend-mode: multiply;"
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
