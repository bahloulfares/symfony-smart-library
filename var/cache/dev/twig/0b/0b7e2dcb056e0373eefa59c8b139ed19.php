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

/* etudiant/livres.html.twig */
class __TwigTemplate_c31530353e8e14f9d2d4e44c535d0d39 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "etudiant/livres.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Catalogue des Livres — Étudiants";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "<!-- Page Header -->
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Catalogue des Ouvrages</h2>
        <p class=\"text-muted mb-0\">Consultez les livres disponibles et réservez votre exemplaire en ligne (validité 24h).</p>
    </div>
    <div>
        <a href=\"";
        // line 13
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_reservations");
        yield "\" class=\"btn btn-outline-custom\">
            <i class=\"bi bi-bookmark-check-fill text-primary\"></i> Mes Réservations en cours
        </a>
    </div>
</div>

<!-- Modern Filter Card -->
<div class=\"card-custom mb-4 p-4\">
    <form method=\"GET\" action=\"";
        // line 21
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_livres");
        yield "\">
        <div class=\"row g-3 align-items-end\">
            <div class=\"col-md-3\">
                <label class=\"form-label small fw-bold text-muted text-uppercase\">Recherche par Auteur</label>
                <div class=\"input-group\">
                    <span class=\"input-group-text bg-light border-end-0 text-muted\">
                        <i class=\"bi bi-person\"></i>
                    </span>
                    <input type=\"text\" name=\"auteur\" class=\"form-control bg-light border-start-0\" 
                           value=\"";
        // line 30
        yield (string) $this->escaper->escape((isset($context["auteurChoisi"]) || array_key_exists("auteurChoisi", $context) ? $context["auteurChoisi"] : (function () { throw new RuntimeError('Variable "auteurChoisi" does not exist.', 30, $this->source); })()), "html", null, true);
        yield "\" placeholder=\"Nom de l\x27auteur...\">
                </div>
            </div>

            <div class=\"col-md-3\">
                <label class=\"form-label small fw-bold text-muted text-uppercase\">Filtrer par Catégorie</label>
                <select name=\"categorie\" class=\"form-select bg-light\">
                    <option value=\"\">Toutes les catégories</option>
                    ";
        // line 38
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 38, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
            // line 39
            yield "                        <option value=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "nom", [], "any", false, false, false, 39), "html", null, true);
            yield "\" ";
            if (((isset($context["catChoisie"]) || array_key_exists("catChoisie", $context) ? $context["catChoisie"] : (function () { throw new RuntimeError('Variable "catChoisie" does not exist.', 39, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "nom", [], "any", false, false, false, 39))) {
                yield "selected";
            }
            yield ">
                            ";
            // line 40
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "nom", [], "any", false, false, false, 40), "html", null, true);
            yield "
                        </option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cat'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 43
        yield "                </select>
            </div>

            <div class=\"col-md-3\">
                <label class=\"form-label small fw-bold text-muted text-uppercase\">Filtrer par Éditeur</label>
                <select name=\"editeur\" class=\"form-select bg-light\">
                    <option value=\"\">Tous les éditeurs</option>
                    ";
        // line 50
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["editeurs"]) || array_key_exists("editeurs", $context) ? $context["editeurs"] : (function () { throw new RuntimeError('Variable "editeurs" does not exist.', 50, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["ed"]) {
            // line 51
            yield "                        <option value=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ed"], "nom", [], "any", false, false, false, 51), "html", null, true);
            yield "\" ";
            if (((isset($context["editeurChoisi"]) || array_key_exists("editeurChoisi", $context) ? $context["editeurChoisi"] : (function () { throw new RuntimeError('Variable "editeurChoisi" does not exist.', 51, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, $context["ed"], "nom", [], "any", false, false, false, 51))) {
                yield "selected";
            }
            yield ">
                            ";
            // line 52
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ed"], "nom", [], "any", false, false, false, 52), "html", null, true);
            yield "
                        </option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['ed'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 55
        yield "                </select>
            </div>

            <div class=\"col-md-3 d-flex gap-2\">
                <button type=\"submit\" class=\"btn btn-primary-gradient flex-fill justify-content-center\">
                    <i class=\"bi bi-search\"></i> Filtrer
                </button>
                ";
        // line 62
        if ((((($tmp = (isset($context["catChoisie"]) || array_key_exists("catChoisie", $context) ? $context["catChoisie"] : (function () { throw new RuntimeError('Variable "catChoisie" does not exist.', 62, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp) || (($tmp = (isset($context["auteurChoisi"]) || array_key_exists("auteurChoisi", $context) ? $context["auteurChoisi"] : (function () { throw new RuntimeError('Variable "auteurChoisi" does not exist.', 62, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) || (($tmp = (isset($context["editeurChoisi"]) || array_key_exists("editeurChoisi", $context) ? $context["editeurChoisi"] : (function () { throw new RuntimeError('Variable "editeurChoisi" does not exist.', 62, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
            // line 63
            yield "                    <a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_livres");
            yield "\" class=\"btn btn-outline-secondary\" title=\"Réinitialiser les filtres\">
                        <i class=\"bi bi-x-lg\"></i>
                    </a>
                ";
        }
        // line 67
        yield "            </div>
        </div>
    </form>
</div>

<!-- Books Grid / Table -->
<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-book-half text-primary\"></i>
            <span>Résultats du catalogue</span>
        </div>
        <span class=\"badge bg-light text-dark border\">";
        // line 79
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["livres"]) || array_key_exists("livres", $context) ? $context["livres"] : (function () { throw new RuntimeError('Variable "livres" does not exist.', 79, $this->source); })())), "html", null, true);
        yield " ouvrage(s) trouvé(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Titre de l\x27ouvrage</th>
                    <th>Auteur(s)</th>
                    <th>Catégorie</th>
                    <th>Éditeur</th>
                    <th>Disponibilité</th>
                    <th class=\"text-end\">Réservation</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 95
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["livres"]) || array_key_exists("livres", $context) ? $context["livres"] : (function () { throw new RuntimeError('Variable "livres" does not exist.', 95, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["livre"]) {
            // line 96
            yield "                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-3 p-2 bg-light text-primary fs-4 d-none d-sm-block\">
                                <i class=\"bi bi-journal-richtext\"></i>
                            </div>
                            <div>
                                <strong class=\"d-block text-dark fs-6\">";
            // line 103
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "titre", [], "any", false, false, false, 103), "html", null, true);
            yield "</strong>
                                <small class=\"text-muted\">ISBN : ";
            // line 104
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "isbn", [], "any", false, false, false, 104), "html", null, true);
            yield " • Année : ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "anneePublication", [], "any", false, false, false, 104), "html", null, true);
            yield "</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        ";
            // line 109
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "auteurs", [], "any", false, false, false, 109));
            $context['_iterated'] = false;
            foreach ($context['_seq'] as $context["_key"] => $context["auteur"]) {
                // line 110
                yield "                            <span class=\"badge bg-light text-dark border me-1\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["auteur"], "prenom", [], "any", false, false, false, 110), "html", null, true);
                yield " ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["auteur"], "nom", [], "any", false, false, false, 110), "html", null, true);
                yield "</span>
                        ";
                $context['_iterated'] = true;
            }
            // line 111
            if (!$context['_iterated']) {
                // line 112
                yield "                            <span class=\"text-muted\">—</span>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['auteur'], $context['_parent'], $context['_iterated']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 114
            yield "                    </td>
                    <td>
                        <span class=\"badge badge-soft-info\">";
            // line 116
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "categorie", [], "any", false, false, false, 116), "nom", [], "any", false, false, false, 116), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        <span class=\"text-muted small\">";
            // line 119
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "editeur", [], "any", false, false, false, 119), "nom", [], "any", false, false, false, 119), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        ";
            // line 122
            if ((((CoreExtension::getAttribute($this->env, $this->source, ($context["disponibilites"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 122), [], "array", true, true, false, 122)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["disponibilites"]) || array_key_exists("disponibilites", $context) ? $context["disponibilites"] : (function () { throw new RuntimeError('Variable "disponibilites" does not exist.', 122, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 122), [], "array", false, false, false, 122), 0)) : (0)) > 0)) {
                // line 123
                yield "                            <span class=\"badge badge-soft-success\">
                                <i class=\"bi bi-check-circle-fill\"></i> ";
                // line 124
                yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["disponibilites"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 124), [], "array", true, true, false, 124)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["disponibilites"]) || array_key_exists("disponibilites", $context) ? $context["disponibilites"] : (function () { throw new RuntimeError('Variable "disponibilites" does not exist.', 124, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 124), [], "array", false, false, false, 124), 0)) : (0)), "html", null, true);
                yield " exemplaire(s) disponible(s)
                            </span>
                        ";
            } else {
                // line 127
                yield "                            <span class=\"badge badge-soft-danger\">
                                <i class=\"bi bi-x-circle-fill\"></i> Épuisé
                            </span>
                        ";
            }
            // line 131
            yield "                    </td>
                    <td class=\"text-end\">
                        ";
            // line 133
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ETUDIANT")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 134
                yield "                            ";
                if ((((CoreExtension::getAttribute($this->env, $this->source, ($context["disponibilites"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 134), [], "array", true, true, false, 134)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["disponibilites"]) || array_key_exists("disponibilites", $context) ? $context["disponibilites"] : (function () { throw new RuntimeError('Variable "disponibilites" does not exist.', 134, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 134), [], "array", false, false, false, 134), 0)) : (0)) > 0)) {
                    // line 135
                    yield "                                <form method=\"post\" action=\"";
                    yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_reserver", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 135)]), "html", null, true);
                    yield "\" style=\"display:inline\">
                                    <input type=\"hidden\" name=\"_token\" value=\"";
                    // line 136
                    yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("reserver-" . CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 136))), "html", null, true);
                    yield "\">
                                    <button type=\"submit\" class=\"btn btn-sm btn-primary-gradient\">
                                        <i class=\"bi bi-bookmark-plus-fill\"></i> Réserver
                                    </button>
                                </form>
                            ";
                } else {
                    // line 142
                    yield "                                <button class=\"btn btn-sm btn-light border text-muted\" disabled>Indisponible</button>
                            ";
                }
                // line 144
                yield "                        ";
            }
            // line 145
            yield "                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 147
        if (!$context['_iterated']) {
            // line 148
            yield "                <tr>
                    <td colspan=\"6\" class=\"text-center py-5 text-muted\">
                        <i class=\"bi bi-search fs-1 d-block mb-2 text-muted\"></i>
                        Aucun livre ne correspond à vos critères de recherche.
                    </td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['livre'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 155
        yield "            </tbody>
        </table>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "etudiant/livres.html.twig";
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
        return array (  376 => 155,  363 => 148,  361 => 147,  355 => 145,  352 => 144,  348 => 142,  339 => 136,  334 => 135,  331 => 134,  329 => 133,  325 => 131,  319 => 127,  313 => 124,  310 => 123,  308 => 122,  302 => 119,  296 => 116,  292 => 114,  284 => 112,  282 => 111,  273 => 110,  268 => 109,  258 => 104,  254 => 103,  245 => 96,  240 => 95,  221 => 79,  207 => 67,  199 => 63,  197 => 62,  188 => 55,  178 => 52,  169 => 51,  165 => 50,  156 => 43,  146 => 40,  137 => 39,  133 => 38,  122 => 30,  110 => 21,  99 => 13,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Catalogue des Livres — Étudiants{% endblock %}

{% block body %}
<!-- Page Header -->
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Catalogue des Ouvrages</h2>
        <p class=\"text-muted mb-0\">Consultez les livres disponibles et réservez votre exemplaire en ligne (validité 24h).</p>
    </div>
    <div>
        <a href=\"{{ path(\x27app_etudiant_reservations\x27) }}\" class=\"btn btn-outline-custom\">
            <i class=\"bi bi-bookmark-check-fill text-primary\"></i> Mes Réservations en cours
        </a>
    </div>
</div>

<!-- Modern Filter Card -->
<div class=\"card-custom mb-4 p-4\">
    <form method=\"GET\" action=\"{{ path(\x27app_etudiant_livres\x27) }}\">
        <div class=\"row g-3 align-items-end\">
            <div class=\"col-md-3\">
                <label class=\"form-label small fw-bold text-muted text-uppercase\">Recherche par Auteur</label>
                <div class=\"input-group\">
                    <span class=\"input-group-text bg-light border-end-0 text-muted\">
                        <i class=\"bi bi-person\"></i>
                    </span>
                    <input type=\"text\" name=\"auteur\" class=\"form-control bg-light border-start-0\" 
                           value=\"{{ auteurChoisi }}\" placeholder=\"Nom de l\x27auteur...\">
                </div>
            </div>

            <div class=\"col-md-3\">
                <label class=\"form-label small fw-bold text-muted text-uppercase\">Filtrer par Catégorie</label>
                <select name=\"categorie\" class=\"form-select bg-light\">
                    <option value=\"\">Toutes les catégories</option>
                    {% for cat in categories %}
                        <option value=\"{{ cat.nom }}\" {% if catChoisie == cat.nom %}selected{% endif %}>
                            {{ cat.nom }}
                        </option>
                    {% endfor %}
                </select>
            </div>

            <div class=\"col-md-3\">
                <label class=\"form-label small fw-bold text-muted text-uppercase\">Filtrer par Éditeur</label>
                <select name=\"editeur\" class=\"form-select bg-light\">
                    <option value=\"\">Tous les éditeurs</option>
                    {% for ed in editeurs %}
                        <option value=\"{{ ed.nom }}\" {% if editeurChoisi == ed.nom %}selected{% endif %}>
                            {{ ed.nom }}
                        </option>
                    {% endfor %}
                </select>
            </div>

            <div class=\"col-md-3 d-flex gap-2\">
                <button type=\"submit\" class=\"btn btn-primary-gradient flex-fill justify-content-center\">
                    <i class=\"bi bi-search\"></i> Filtrer
                </button>
                {% if catChoisie or auteurChoisi or editeurChoisi %}
                    <a href=\"{{ path(\x27app_etudiant_livres\x27) }}\" class=\"btn btn-outline-secondary\" title=\"Réinitialiser les filtres\">
                        <i class=\"bi bi-x-lg\"></i>
                    </a>
                {% endif %}
            </div>
        </div>
    </form>
</div>

<!-- Books Grid / Table -->
<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-book-half text-primary\"></i>
            <span>Résultats du catalogue</span>
        </div>
        <span class=\"badge bg-light text-dark border\">{{ livres|length }} ouvrage(s) trouvé(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Titre de l\x27ouvrage</th>
                    <th>Auteur(s)</th>
                    <th>Catégorie</th>
                    <th>Éditeur</th>
                    <th>Disponibilité</th>
                    <th class=\"text-end\">Réservation</th>
                </tr>
            </thead>
            <tbody>
            {% for livre in livres %}
                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-3 p-2 bg-light text-primary fs-4 d-none d-sm-block\">
                                <i class=\"bi bi-journal-richtext\"></i>
                            </div>
                            <div>
                                <strong class=\"d-block text-dark fs-6\">{{ livre.titre }}</strong>
                                <small class=\"text-muted\">ISBN : {{ livre.isbn }} • Année : {{ livre.anneePublication }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        {% for auteur in livre.auteurs %}
                            <span class=\"badge bg-light text-dark border me-1\">{{ auteur.prenom }} {{ auteur.nom }}</span>
                        {% else %}
                            <span class=\"text-muted\">—</span>
                        {% endfor %}
                    </td>
                    <td>
                        <span class=\"badge badge-soft-info\">{{ livre.categorie.nom }}</span>
                    </td>
                    <td>
                        <span class=\"text-muted small\">{{ livre.editeur.nom }}</span>
                    </td>
                    <td>
                        {% if disponibilites[livre.id]|default(0) > 0 %}
                            <span class=\"badge badge-soft-success\">
                                <i class=\"bi bi-check-circle-fill\"></i> {{ disponibilites[livre.id]|default(0) }} exemplaire(s) disponible(s)
                            </span>
                        {% else %}
                            <span class=\"badge badge-soft-danger\">
                                <i class=\"bi bi-x-circle-fill\"></i> Épuisé
                            </span>
                        {% endif %}
                    </td>
                    <td class=\"text-end\">
                        {% if is_granted(\x27ROLE_ETUDIANT\x27) %}
                            {% if disponibilites[livre.id]|default(0) > 0 %}
                                <form method=\"post\" action=\"{{ path(\x27app_etudiant_reserver\x27, {\x27id\x27: livre.id}) }}\" style=\"display:inline\">
                                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27reserver-\x27 ~ livre.id) }}\">
                                    <button type=\"submit\" class=\"btn btn-sm btn-primary-gradient\">
                                        <i class=\"bi bi-bookmark-plus-fill\"></i> Réserver
                                    </button>
                                </form>
                            {% else %}
                                <button class=\"btn btn-sm btn-light border text-muted\" disabled>Indisponible</button>
                            {% endif %}
                        {% endif %}
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"6\" class=\"text-center py-5 text-muted\">
                        <i class=\"bi bi-search fs-1 d-block mb-2 text-muted\"></i>
                        Aucun livre ne correspond à vos critères de recherche.
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "etudiant/livres.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\etudiant\\livres.html.twig");
    }
}
