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

/* etudiant/dashboard.html.twig */
class __TwigTemplate_842f0235414948304249dc2e632ddd5a extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "etudiant/dashboard.html.twig"));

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

        yield "Espace Étudiant — Médiathèque";
        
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
        yield "<!-- Hero Student -->
<div class=\"card-custom p-4 p-md-5 mb-4 text-white position-relative overflow-hidden\" 
     style=\"background: linear-gradient(135deg, #0f172a 0%, #064e3b 50%, #047857 100%);\">
    <div class=\"position-relative z-1 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
        <div>
            <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-white small mb-2\">
                <i class=\"bi bi-mortarboard-fill text-warning\"></i>
                <span>Portail Étudiant</span>
            </div>
            <h1 class=\"fw-bold mb-1\">Bienvenue, ";
        // line 15
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 15, $this->source); })()), "user", [], "any", false, false, false, 15), "email", [], "any", false, false, false, 15), "html", null, true);
        yield "</h1>
            <p class=\"text-white-70 mb-0\">Consultez vos emprunts en cours, suivez vos réservations et découvrez de nouveaux livres.</p>
        </div>
        <div>
            <a href=\"";
        // line 19
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_livres");
        yield "\" class=\"btn btn-light px-4 py-2 fw-bold text-success shadow-sm\">
                <i class=\"bi bi-search me-1\"></i> Explorer le Catalogue
            </a>
        </div>
    </div>
</div>

<!-- 2 Metrics Cards -->
<div class=\"row g-4 mb-4\">
    <div class=\"col-md-6\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Réservations Actives</div>
                    <div class=\"stat-val text-primary\">";
        // line 33
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["reservations_actives"]) || array_key_exists("reservations_actives", $context) ? $context["reservations_actives"] : (function () { throw new RuntimeError('Variable "reservations_actives" does not exist.', 33, $this->source); })())), "html", null, true);
        yield "</div>
                </div>
                <div class=\"stat-icon-wrapper text-primary\" style=\"background: #e0e7ff;\">
                    <i class=\"bi bi-bookmark-star-fill\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">À retirer au guichet sous 24h</small>
                <a href=\"";
        // line 41
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_reservations");
        yield "\" class=\"text-decoration-none fw-semibold small text-primary\">
                    Gérer <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <div class=\"col-md-6\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Livres Actuellement Empruntés</div>
                    <div class=\"stat-val text-success\">";
        // line 53
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["emprunts_en_cours"]) || array_key_exists("emprunts_en_cours", $context) ? $context["emprunts_en_cours"] : (function () { throw new RuntimeError('Variable "emprunts_en_cours" does not exist.', 53, $this->source); })())), "html", null, true);
        yield " / 3</div>
                </div>
                <div class=\"stat-icon-wrapper text-success\" style=\"background: #dcfce7;\">
                    <i class=\"bi bi-book-half\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Plafond : max 3 emprunts simultanés</small>
                <span class=\"badge bg-light text-muted border\">Règle ISET</span>
            </div>
        </div>
    </div>
</div>

<!-- Active Reservations Table -->
<div class=\"card-custom mb-4\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-clock-history text-warning\"></i>
            <span>Mes Réservations en cours</span>
        </div>
        <a href=\"";
        // line 74
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_livres");
        yield "\" class=\"btn btn-sm btn-outline-custom\">
            + Réserver un autre livre
        </a>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date de réservation</th>
                    <th>Expiration (Délai 24h)</th>
                    <th>Statut</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 91
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reservations_actives"]) || array_key_exists("reservations_actives", $context) ? $context["reservations_actives"] : (function () { throw new RuntimeError('Variable "reservations_actives" does not exist.', 91, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["r"]) {
            // line 92
            yield "                <tr>
                    <td>
                        <strong class=\"text-dark\">";
            // line 94
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 94)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 94), "titre", [], "any", false, false, false, 94), "html", null, true)) : ("—"));
            yield "</strong>
                    </td>
                    <td>";
            // line 96
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "creLe", [], "any", false, false, false, 96), "d/m/Y à H:i"), "html", null, true);
            yield "</td>
                    <td>
                        <span class=\"badge badge-soft-warning\">
                            <i class=\"bi bi-hourglass-split\"></i> ";
            // line 99
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "expireLe", [], "any", false, false, false, 99), "d/m/Y à H:i"), "html", null, true);
            yield "
                        </span>
                    </td>
                    <td>
                        <span class=\"badge badge-soft-success\">";
            // line 103
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "statut", [], "any", false, false, false, 103), "html", null, true);
            yield "</span>
                    </td>
                    <td class=\"text-end\">
                        <form method=\"post\" action=\"";
            // line 106
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_reservation_annuler", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 106)]), "html", null, true);
            yield "\" onsubmit=\"return confirm(\x27Annuler cette réservation ?\x27);\">
                            <input type=\"hidden\" name=\"_token\" value=\"";
            // line 107
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("annuler-" . CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 107))), "html", null, true);
            yield "\">
                            <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">
                                <i class=\"bi bi-x-circle\"></i> Annuler
                            </button>
                        </form>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 114
        if (!$context['_iterated']) {
            // line 115
            yield "                <tr>
                    <td colspan=\"5\" class=\"text-center py-4 text-muted\">
                        Vous n\x27avez aucune réservation active en cours.
                    </td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['r'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 121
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
        return "etudiant/dashboard.html.twig";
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
        return array (  258 => 121,  246 => 115,  244 => 114,  232 => 107,  228 => 106,  222 => 103,  215 => 99,  209 => 96,  204 => 94,  200 => 92,  195 => 91,  175 => 74,  151 => 53,  136 => 41,  125 => 33,  108 => 19,  101 => 15,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Espace Étudiant — Médiathèque{% endblock %}

{% block body %}
<!-- Hero Student -->
<div class=\"card-custom p-4 p-md-5 mb-4 text-white position-relative overflow-hidden\" 
     style=\"background: linear-gradient(135deg, #0f172a 0%, #064e3b 50%, #047857 100%);\">
    <div class=\"position-relative z-1 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
        <div>
            <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-white small mb-2\">
                <i class=\"bi bi-mortarboard-fill text-warning\"></i>
                <span>Portail Étudiant</span>
            </div>
            <h1 class=\"fw-bold mb-1\">Bienvenue, {{ app.user.email }}</h1>
            <p class=\"text-white-70 mb-0\">Consultez vos emprunts en cours, suivez vos réservations et découvrez de nouveaux livres.</p>
        </div>
        <div>
            <a href=\"{{ path(\x27app_etudiant_livres\x27) }}\" class=\"btn btn-light px-4 py-2 fw-bold text-success shadow-sm\">
                <i class=\"bi bi-search me-1\"></i> Explorer le Catalogue
            </a>
        </div>
    </div>
</div>

<!-- 2 Metrics Cards -->
<div class=\"row g-4 mb-4\">
    <div class=\"col-md-6\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Réservations Actives</div>
                    <div class=\"stat-val text-primary\">{{ reservations_actives|length }}</div>
                </div>
                <div class=\"stat-icon-wrapper text-primary\" style=\"background: #e0e7ff;\">
                    <i class=\"bi bi-bookmark-star-fill\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">À retirer au guichet sous 24h</small>
                <a href=\"{{ path(\x27app_etudiant_reservations\x27) }}\" class=\"text-decoration-none fw-semibold small text-primary\">
                    Gérer <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <div class=\"col-md-6\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Livres Actuellement Empruntés</div>
                    <div class=\"stat-val text-success\">{{ emprunts_en_cours|length }} / 3</div>
                </div>
                <div class=\"stat-icon-wrapper text-success\" style=\"background: #dcfce7;\">
                    <i class=\"bi bi-book-half\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Plafond : max 3 emprunts simultanés</small>
                <span class=\"badge bg-light text-muted border\">Règle ISET</span>
            </div>
        </div>
    </div>
</div>

<!-- Active Reservations Table -->
<div class=\"card-custom mb-4\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-clock-history text-warning\"></i>
            <span>Mes Réservations en cours</span>
        </div>
        <a href=\"{{ path(\x27app_etudiant_livres\x27) }}\" class=\"btn btn-sm btn-outline-custom\">
            + Réserver un autre livre
        </a>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date de réservation</th>
                    <th>Expiration (Délai 24h)</th>
                    <th>Statut</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            {% for r in reservations_actives %}
                <tr>
                    <td>
                        <strong class=\"text-dark\">{{ r.livre ? r.livre.titre : \x27—\x27 }}</strong>
                    </td>
                    <td>{{ r.creLe|date(\x27d/m/Y à H:i\x27) }}</td>
                    <td>
                        <span class=\"badge badge-soft-warning\">
                            <i class=\"bi bi-hourglass-split\"></i> {{ r.expireLe|date(\x27d/m/Y à H:i\x27) }}
                        </span>
                    </td>
                    <td>
                        <span class=\"badge badge-soft-success\">{{ r.statut }}</span>
                    </td>
                    <td class=\"text-end\">
                        <form method=\"post\" action=\"{{ path(\x27app_etudiant_reservation_annuler\x27, {id: r.id}) }}\" onsubmit=\"return confirm(\x27Annuler cette réservation ?\x27);\">
                            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27annuler-\x27~r.id) }}\">
                            <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">
                                <i class=\"bi bi-x-circle\"></i> Annuler
                            </button>
                        </form>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"5\" class=\"text-center py-4 text-muted\">
                        Vous n\x27avez aucune réservation active en cours.
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "etudiant/dashboard.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\etudiant\\dashboard.html.twig");
    }
}
