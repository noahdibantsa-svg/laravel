<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Premier Projet Laravel</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; scroll-behavior: smooth; }
        body { background: #f4f7f6; color: #333; line-height: 1.6; }
        header { background: #ef3b2d; color: white; padding: 1rem 2rem; position: sticky; top: 0; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; }
        section { max-width: 900px; margin: 20px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 92%; }
        h2 { color: #ef3b2d; margin-bottom: 12px; border-bottom: 2px solid #f4f7f6; padding-bottom: 5px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-top: 15px; }
        .card { border: 1px solid #ddd; padding: 15px; border-radius: 6px; background: #fafafa; }
        footer { background: #222; color: #aaa; text-align: center; padding: 15px; margin-top: 30px; }
    </style>
</head>
<body>
    <header>
        <h1>MonSiteLaravel</h1>
        <nav>
            <a href="#accueil">Accueil</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <section id="accueil">
        <h2>Bienvenue sur mon premier site statique Laravel</h2>
        <p>Ce site web est développé avec le framework PHP <strong>Laravel</strong> et le moteur de templates <strong>Blade</strong>.</p>
    </section>

    <section id="services">
        <h2>Nos Services</h2>
        <div class="grid">
            <div class="card"><h3>Développement Web</h3><p>Création d'applications modernes avec Laravel.</p></div>
            <div class="card"><h3>Design Responsive</h3><p>Adapté aux mobiles et ordinateurs.</p></div>
            <div class="card"><h3>Hébergement Cloud</h3><p>Déploiement via GitHub et Docker.</p></div>
        </div>
    </section>

    <section id="contact">
        <h2>Contact</h2>
        <p><strong>Email :</strong> contact@monsitelaravel.com</p>
        <p><strong>Ville :</strong> Pointe-Noire, Congo</p>
    </section>

    <footer>&copy; {{ date('Y') }} - Premier projet statique Laravel</footer>
</body>
</html>
