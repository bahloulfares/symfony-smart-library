<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* base.html.twig */
class __TwigTemplate_f37c59d219db1413798c74f37a26c43d extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap\" rel=\"stylesheet\">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css\">

    <style>
        :root {
            --font-family: \x27Plus Jakarta Sans\x27, -apple-system, BlinkMacSystemFont, sans-serif;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #eef2ff;
            --accent: #8b5cf6;
            --surface: #ffffff;
            --bg-app: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.07), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.08), 0 4px 6px -4px rgb(0 0 0 / 0.04);
            --shadow-hover: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.04);
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-app);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            letter-spacing: -0.01em;
        }

        /* Glassmorphism Navbar */
        .app-navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0.85rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.25rem;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .brand-icon {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.15rem;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            font-size: 0.92rem;
            padding: 0.5rem 0.9rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-link.active {
            color: #ffffff !important;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        /* User badge */
        .user-pill {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: #e2e8f0;
        }

        .user-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }

        .btn-logout {
            color: #f87171 !important;
            border: 1px solid rgba(248, 113, 113, 0.3);
            border-radius: 8px;
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: rgba(248, 113, 113, 0.15);
            color: #fca5a5 !important;
        }

        /* Modern Cards */
        .card-custom {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            transition: all 0.25s ease;
            overflow: hidden;
        }

        .card-custom:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header-clean {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Buttons */
        .btn-primary-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        }

        .btn-ai-gradient {
            background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-ai-gradient:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #c026d3 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.45);
        }

        .btn-outline-custom {
            border: 1px solid var(--border-color);
            background: white;
            color: var(--text-main);
            font-weight: 600;
            border-radius: 10px;
            padding: 0.55rem 1.15rem;
            transition: all 0.2s ease;
        }

        .btn-outline-custom:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: var(--text-main);
        }

        /* Modern Tables */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
            padding: 1rem 1.25rem;
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border-color);
        }

        .table-custom td {
            padding: 1.1rem 1.25rem;
            vertical-align: middle;
            color: #334155;
            font-size: 0.92rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tr:hover td {
            background-color: #f8fafc;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 16px;
            padding: 1.5rem;
            background: white;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 1rem;
        }

        .stat-val {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.35rem;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        /* Badges */
        .badge-soft {
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .badge-soft-success { background: #dcfce7; color: #15803d; }
        .badge-soft-danger { background: #ffe4e6; color: #be123c; }
        .badge-soft-warning { background: #fef3c7; color: #b45309; }
        .badge-soft-primary { background: #e0e7ff; color: #4338ca; }
        .badge-soft-info { background: #e0f2fe; color: #0369a1; }
        .badge-soft-ai { background: #f3e8ff; color: #7e22ce; border: 1px solid #d8b4fe; }

        /* Floating Flash Alerts */
        .alert-floating {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 1.5rem;
        }

        /* Footer */
        .app-footer {
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            background: white;
            padding: 1.5rem 0;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
    ";
        // line 337
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 338
        yield "</head>
<body>

<!-- Navigation Bar -->
<nav class=\"navbar navbar-expand-lg app-navbar sticky-top\">
    <div class=\"container\">
        <a class=\"navbar-brand\" href=\"";
        // line 344
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">
            <span class=\"brand-icon\">
                <i class=\"bi bi-book-half\"></i>
            </span>
            <span>Biblio<span style=\"color: #818cf8;\">Smart</span></span>
            <span class=\"badge badge-soft-ai ms-2 d-none d-sm-inline-flex\">
                <i class=\"bi bi-stars\"></i> IA Inside
            </span>
        </a>

        <button class=\"navbar-toggler border-0 text-white\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarContent\">
            <i class=\"bi bi-list fs-2\"></i>
        </button>

        <div class=\"collapse navbar-collapse\" id=\"navbarContent\">
            <ul class=\"navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3\">
                ";
        // line 360
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_AGENT")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 361
            yield "                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
            // line 362
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
            yield "\">
                            <i class=\"bi bi-speedometer2\"></i> Dashboard
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
            // line 367
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_livres");
            yield "\">
                            <i class=\"bi bi-journal-bookmark\"></i> Livres
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
            // line 372
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunts");
            yield "\">
                            <i class=\"bi bi-arrow-left-right\"></i> Emprunts & Retours
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link text-warning\" href=\"";
            // line 377
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances");
            yield "\">
                            <i class=\"bi bi-robot\"></i> Relances IA
                        </a>
                    </li>
                ";
        }
        // line 382
        yield "
                ";
        // line 383
        if (((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ETUDIANT")) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !(($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_AGENT")) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
            // line 384
            yield "                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
            // line 385
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_dashboard");
            yield "\">
                            <i class=\"bi bi-house\"></i> Mon Espace
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
            // line 390
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_livres");
            yield "\">
                            <i class=\"bi bi-search\"></i> Catalogue Livres
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
            // line 395
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_reservations");
            yield "\">
                            <i class=\"bi bi-bookmark-check\"></i> Mes Réservations
                        </a>
                    </li>
                ";
        }
        // line 400
        yield "            </ul>

            <div class=\"d-flex align-items-center gap-3\">
                ";
        // line 403
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("IS_AUTHENTICATED_REMEMBERED")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 404
            yield "                    <div class=\"user-pill\">
                        <span class=\"user-avatar\">
                            ";
            // line 406
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 406, $this->source); })()), "user", [], "any", false, false, false, 406), "email", [], "any", false, false, false, 406), 0, 1)), "html", null, true);
            yield "
                        </span>
                        <div class=\"d-flex flex-column\" style=\"line-height: 1.1;\">
                            <span class=\"fw-bold\">";
            // line 409
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 409, $this->source); })()), "user", [], "any", false, false, false, 409), "email", [], "any", false, false, false, 409), "html", null, true);
            yield "</span>
                            <small class=\"text-white-50\" style=\"font-size: 0.72rem;\">
                                ";
            // line 411
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_AGENT")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 412
                yield "                                    <span class=\"text-warning\"><i class=\"bi bi-shield-lock-fill\"></i> Agent Bibliothécaire</span>
                                ";
            } else {
                // line 414
                yield "                                    <span class=\"text-info\"><i class=\"bi bi-mortarboard-fill\"></i> Étudiant</span>
                                ";
            }
            // line 416
            yield "                            </small>
                        </div>
                    </div>
                    <a href=\"";
            // line 419
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\" class=\"btn btn-logout\" title=\"Se déconnecter\">
                        <i class=\"bi bi-box-arrow-right\"></i> Déconnexion
                    </a>
                ";
        } else {
            // line 423
            yield "                    <a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"btn btn-primary-gradient\">
                        <i class=\"bi bi-door-open-fill\"></i> Connexion
                    </a>
                ";
        }
        // line 427
        yield "            </div>
        </div>
    </div>
</nav>

<!-- Main Container -->
<main class=\"container my-4 my-md-5 flex-grow-1\">
    <!-- Flash Messages with Icons -->
    ";
        // line 435
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 435, $this->source); })()), "flashes", ["success"], "method", false, false, false, 435));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 436
            yield "        <div class=\"alert alert-floating alert-success bg-white border-start border-4 border-success text-success\">
            <i class=\"bi bi-check-circle-fill fs-5\"></i>
            <div>";
            // line 438
            yield (string) $this->escaper->escape($context["message"], "html", null, true);
            yield "</div>
            <button type=\"button\" class=\"btn-close ms-auto\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 442
        yield "
    ";
        // line 443
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 443, $this->source); })()), "flashes", ["notice"], "method", false, false, false, 443));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 444
            yield "        <div class=\"alert alert-floating alert-info bg-white border-start border-4 border-info text-info\">
            <i class=\"bi bi-info-circle-fill fs-5\"></i>
            <div>";
            // line 446
            yield (string) $this->escaper->escape($context["message"], "html", null, true);
            yield "</div>
            <button type=\"button\" class=\"btn-close ms-auto\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 450
        yield "
    ";
        // line 451
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 451, $this->source); })()), "flashes", ["error"], "method", false, false, false, 451));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 452
            yield "        <div class=\"alert alert-floating alert-danger bg-white border-start border-4 border-danger text-danger\">
            <i class=\"bi bi-exclamation-triangle-fill fs-5\"></i>
            <div>";
            // line 454
            yield (string) $this->escaper->escape($context["message"], "html", null, true);
            yield "</div>
            <button type=\"button\" class=\"btn-close ms-auto\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 458
        yield "
    ";
        // line 459
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 460
        yield "</main>

<!-- Footer -->
<footer class=\"app-footer\">
    <div class=\"container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2\">
        <div class=\"d-flex align-items-center gap-2\">
            <span class=\"brand-icon\" style=\"width: 26px; height: 26px; font-size: 0.8rem;\">
                <i class=\"bi bi-book\"></i>
            </span>
            <span><strong>BiblioSmart</strong> — Mini-projet Framework Web Avancé</span>
        </div>
        <div>
            <span class=\"badge bg-light text-muted border me-2\">Symfony 7.4</span>
            <span class=\"badge bg-light text-muted border me-2\">Ollama (LLaMA 3.2)</span>
            <span>ISET Sfax • MP DSIR (2026/2027)</span>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>
";
        // line 481
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 482
        yield "</body>
</html>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Médiathèque ISET Sfax & Agent IA";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 337
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 459
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 481
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  707 => 481,  691 => 459,  675 => 337,  658 => 6,  648 => 482,  646 => 481,  623 => 460,  621 => 459,  618 => 458,  607 => 454,  603 => 452,  599 => 451,  596 => 450,  585 => 446,  581 => 444,  577 => 443,  574 => 442,  563 => 438,  559 => 436,  555 => 435,  545 => 427,  537 => 423,  530 => 419,  525 => 416,  521 => 414,  517 => 412,  515 => 411,  510 => 409,  504 => 406,  500 => 404,  498 => 403,  493 => 400,  485 => 395,  477 => 390,  469 => 385,  466 => 384,  464 => 383,  461 => 382,  453 => 377,  445 => 372,  437 => 367,  429 => 362,  426 => 361,  424 => 360,  405 => 344,  397 => 338,  395 => 337,  61 => 6,  54 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}Médiathèque ISET Sfax & Agent IA{% endblock %}</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap\" rel=\"stylesheet\">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css\">

    <style>
        :root {
            --font-family: \x27Plus Jakarta Sans\x27, -apple-system, BlinkMacSystemFont, sans-serif;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #eef2ff;
            --accent: #8b5cf6;
            --surface: #ffffff;
            --bg-app: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.07), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.08), 0 4px 6px -4px rgb(0 0 0 / 0.04);
            --shadow-hover: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.04);
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-app);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            letter-spacing: -0.01em;
        }

        /* Glassmorphism Navbar */
        .app-navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0.85rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.25rem;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .brand-icon {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.15rem;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            font-size: 0.92rem;
            padding: 0.5rem 0.9rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-link.active {
            color: #ffffff !important;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        /* User badge */
        .user-pill {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: #e2e8f0;
        }

        .user-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }

        .btn-logout {
            color: #f87171 !important;
            border: 1px solid rgba(248, 113, 113, 0.3);
            border-radius: 8px;
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: rgba(248, 113, 113, 0.15);
            color: #fca5a5 !important;
        }

        /* Modern Cards */
        .card-custom {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            transition: all 0.25s ease;
            overflow: hidden;
        }

        .card-custom:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header-clean {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Buttons */
        .btn-primary-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        }

        .btn-ai-gradient {
            background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-ai-gradient:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #c026d3 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.45);
        }

        .btn-outline-custom {
            border: 1px solid var(--border-color);
            background: white;
            color: var(--text-main);
            font-weight: 600;
            border-radius: 10px;
            padding: 0.55rem 1.15rem;
            transition: all 0.2s ease;
        }

        .btn-outline-custom:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: var(--text-main);
        }

        /* Modern Tables */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
            padding: 1rem 1.25rem;
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border-color);
        }

        .table-custom td {
            padding: 1.1rem 1.25rem;
            vertical-align: middle;
            color: #334155;
            font-size: 0.92rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tr:hover td {
            background-color: #f8fafc;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 16px;
            padding: 1.5rem;
            background: white;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 1rem;
        }

        .stat-val {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.35rem;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        /* Badges */
        .badge-soft {
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .badge-soft-success { background: #dcfce7; color: #15803d; }
        .badge-soft-danger { background: #ffe4e6; color: #be123c; }
        .badge-soft-warning { background: #fef3c7; color: #b45309; }
        .badge-soft-primary { background: #e0e7ff; color: #4338ca; }
        .badge-soft-info { background: #e0f2fe; color: #0369a1; }
        .badge-soft-ai { background: #f3e8ff; color: #7e22ce; border: 1px solid #d8b4fe; }

        /* Floating Flash Alerts */
        .alert-floating {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 1.5rem;
        }

        /* Footer */
        .app-footer {
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            background: white;
            padding: 1.5rem 0;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
    {% block stylesheets %}{% endblock %}
</head>
<body>

<!-- Navigation Bar -->
<nav class=\"navbar navbar-expand-lg app-navbar sticky-top\">
    <div class=\"container\">
        <a class=\"navbar-brand\" href=\"{{ path(\x27app_home\x27) }}\">
            <span class=\"brand-icon\">
                <i class=\"bi bi-book-half\"></i>
            </span>
            <span>Biblio<span style=\"color: #818cf8;\">Smart</span></span>
            <span class=\"badge badge-soft-ai ms-2 d-none d-sm-inline-flex\">
                <i class=\"bi bi-stars\"></i> IA Inside
            </span>
        </a>

        <button class=\"navbar-toggler border-0 text-white\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarContent\">
            <i class=\"bi bi-list fs-2\"></i>
        </button>

        <div class=\"collapse navbar-collapse\" id=\"navbarContent\">
            <ul class=\"navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3\">
                {% if is_granted(\x27ROLE_AGENT\x27) %}
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path(\x27app_admin_dashboard\x27) }}\">
                            <i class=\"bi bi-speedometer2\"></i> Dashboard
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path(\x27app_admin_livres\x27) }}\">
                            <i class=\"bi bi-journal-bookmark\"></i> Livres
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path(\x27app_admin_emprunts\x27) }}\">
                            <i class=\"bi bi-arrow-left-right\"></i> Emprunts & Retours
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link text-warning\" href=\"{{ path(\x27app_admin_relances\x27) }}\">
                            <i class=\"bi bi-robot\"></i> Relances IA
                        </a>
                    </li>
                {% endif %}

                {% if is_granted(\x27ROLE_ETUDIANT\x27) and not is_granted(\x27ROLE_AGENT\x27) %}
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path(\x27app_etudiant_dashboard\x27) }}\">
                            <i class=\"bi bi-house\"></i> Mon Espace
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path(\x27app_etudiant_livres\x27) }}\">
                            <i class=\"bi bi-search\"></i> Catalogue Livres
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path(\x27app_etudiant_reservations\x27) }}\">
                            <i class=\"bi bi-bookmark-check\"></i> Mes Réservations
                        </a>
                    </li>
                {% endif %}
            </ul>

            <div class=\"d-flex align-items-center gap-3\">
                {% if is_granted(\x27IS_AUTHENTICATED_REMEMBERED\x27) %}
                    <div class=\"user-pill\">
                        <span class=\"user-avatar\">
                            {{ app.user.email|slice(0, 1)|upper }}
                        </span>
                        <div class=\"d-flex flex-column\" style=\"line-height: 1.1;\">
                            <span class=\"fw-bold\">{{ app.user.email }}</span>
                            <small class=\"text-white-50\" style=\"font-size: 0.72rem;\">
                                {% if is_granted(\x27ROLE_AGENT\x27) %}
                                    <span class=\"text-warning\"><i class=\"bi bi-shield-lock-fill\"></i> Agent Bibliothécaire</span>
                                {% else %}
                                    <span class=\"text-info\"><i class=\"bi bi-mortarboard-fill\"></i> Étudiant</span>
                                {% endif %}
                            </small>
                        </div>
                    </div>
                    <a href=\"{{ path(\x27app_logout\x27) }}\" class=\"btn btn-logout\" title=\"Se déconnecter\">
                        <i class=\"bi bi-box-arrow-right\"></i> Déconnexion
                    </a>
                {% else %}
                    <a href=\"{{ path(\x27app_login\x27) }}\" class=\"btn btn-primary-gradient\">
                        <i class=\"bi bi-door-open-fill\"></i> Connexion
                    </a>
                {% endif %}
            </div>
        </div>
    </div>
</nav>

<!-- Main Container -->
<main class=\"container my-4 my-md-5 flex-grow-1\">
    <!-- Flash Messages with Icons -->
    {% for message in app.flashes(\x27success\x27) %}
        <div class=\"alert alert-floating alert-success bg-white border-start border-4 border-success text-success\">
            <i class=\"bi bi-check-circle-fill fs-5\"></i>
            <div>{{ message }}</div>
            <button type=\"button\" class=\"btn-close ms-auto\" data-bs-dismiss=\"alert\"></button>
        </div>
    {% endfor %}

    {% for message in app.flashes(\x27notice\x27) %}
        <div class=\"alert alert-floating alert-info bg-white border-start border-4 border-info text-info\">
            <i class=\"bi bi-info-circle-fill fs-5\"></i>
            <div>{{ message }}</div>
            <button type=\"button\" class=\"btn-close ms-auto\" data-bs-dismiss=\"alert\"></button>
        </div>
    {% endfor %}

    {% for message in app.flashes(\x27error\x27) %}
        <div class=\"alert alert-floating alert-danger bg-white border-start border-4 border-danger text-danger\">
            <i class=\"bi bi-exclamation-triangle-fill fs-5\"></i>
            <div>{{ message }}</div>
            <button type=\"button\" class=\"btn-close ms-auto\" data-bs-dismiss=\"alert\"></button>
        </div>
    {% endfor %}

    {% block body %}{% endblock %}
</main>

<!-- Footer -->
<footer class=\"app-footer\">
    <div class=\"container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2\">
        <div class=\"d-flex align-items-center gap-2\">
            <span class=\"brand-icon\" style=\"width: 26px; height: 26px; font-size: 0.8rem;\">
                <i class=\"bi bi-book\"></i>
            </span>
            <span><strong>BiblioSmart</strong> — Mini-projet Framework Web Avancé</span>
        </div>
        <div>
            <span class=\"badge bg-light text-muted border me-2\">Symfony 7.4</span>
            <span class=\"badge bg-light text-muted border me-2\">Ollama (LLaMA 3.2)</span>
            <span>ISET Sfax • MP DSIR (2026/2027)</span>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>
{% block javascripts %}{% endblock %}
</body>
</html>
", "base.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\base.html.twig");
    }
}
