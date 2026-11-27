<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Statistiques de visites</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        html, body { margin: 0; padding: 0; background: transparent; font-family: Figtree, ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body>
    {{-- Page affichée dans le tableau de bord de l'admin (Dashboard.vue), dans un cadre de même origine --}}
    <x-stats::dashboard />

    <script>
        // Ajuste la hauteur du cadre parent au contenu
        (function () {
            function send() {
                window.parent.postMessage({ lstatsHeight: document.documentElement.scrollHeight }, window.location.origin);
            }
            window.addEventListener('load', send);
            window.addEventListener('resize', send);
        })();
    </script>
</body>
</html>
