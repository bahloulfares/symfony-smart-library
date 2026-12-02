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

/* admin/dashboard.html.twig */
class __TwigTemplate_475d3246d8f634535744e3bdbed27c14 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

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

        yield "Dashboard Agent — Médiathèque";
        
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
        yield "<!-- Hero Header -->
<div class=\"card-custom p-4 p-md-5 mb-4 text-white position-relative overflow-hidden\" 
     style=\"background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);\">
    <div class=\"position-relative z-1 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
        <div>
            <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-white-70 small mb-2\">
                <i class=\"bi bi-shield-check text-warning\"></i>
                <span>Espace d\x27Administration Bibliothécaire</span>
            </div>
            <h1 class=\"fw-bold mb-1\">Bienvenue sur votre Dashboard</h1>
            <p class=\"text-white-50 mb-0\">Supervisez les emprunts, gérez le catalogue et contrôlez les relances IA.</p>
        </div>
        <div class=\"d-flex gap-2\">
            <a href=\"";
        // line 19
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances");
        yield "\" class=\"btn btn-ai-gradient\">
                <i class=\"bi bi-robot\"></i>
                <span>Relances IA</span>
                ";
        // line 22
        if (((isset($context["nb_relances_attente"]) || array_key_exists("nb_relances_attente", $context) ? $context["nb_relances_attente"] : (function () { throw new RuntimeError('Variable "nb_relances_attente" does not exist.', 22, $this->source); })()) > 0)) {
            // line 23
            yield "                    <span class=\"badge bg-white text-dark ms-1\">";
            yield (string) $this->escaper->escape((isset($context["nb_relances_attente"]) || array_key_exists("nb_relances_attente", $context) ? $context["nb_relances_attente"] : (function () { throw new RuntimeError('Variable "nb_relances_attente" does not exist.', 23, $this->source); })()), "html", null, true);
            yield "</span>
                ";
        }
        // line 25
        yield "            </a>
            <a href=\"";
        // line 26
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_livres_new");
        yield "\" class=\"btn btn-outline-light\">
                <i class=\"bi bi-plus-lg\"></i> Nouveau Livre
            </a>
        </div>
    </div>
    <!-- Decorative background elements -->
    <div style=\"position: absolute; right: -40px; top: -40px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(99,102,241,0.25) 0%, rgba(0,0,0,0) 70%); border-radius: 50%;\"></div>
</div>

<!-- 4 Key Stat Cards -->
<div class=\"row g-3 g-md-4 mb-4\">
    <!-- Emprunts actifs -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Emprunts en cours</div>
                    <div class=\"stat-val text-primary\">";
        // line 43
        yield (string) $this->escaper->escape((isset($context["nb_emprunts_actifs"]) || array_key_exists("nb_emprunts_actifs", $context) ? $context["nb_emprunts_actifs"] : (function () { throw new RuntimeError('Variable "nb_emprunts_actifs" does not exist.', 43, $this->source); })()), "html", null, true);
        yield "</div>
                </div>
                <div class=\"stat-icon-wrapper bg-indigo-50 text-primary\" style=\"background: #e0e7ff;\">
                    <i class=\"bi bi-journal-arrow-up\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Prêts physiques actifs</small>
                <a href=\"";
        // line 51
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunts");
        yield "\" class=\"text-decoration-none fw-semibold small text-primary\">
                    Consulter <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- En retard -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Emprunts en retard</div>
                    <div class=\"stat-val text-danger\">";
        // line 64
        yield (string) $this->escaper->escape((isset($context["nb_emprunts_retard"]) || array_key_exists("nb_emprunts_retard", $context) ? $context["nb_emprunts_retard"] : (function () { throw new RuntimeError('Variable "nb_emprunts_retard" does not exist.', 64, $this->source); })()), "html", null, true);
        yield "</div>
                </div>
                <div class=\"stat-icon-wrapper text-danger\" style=\"background: #ffe4e6;\">
                    <i class=\"bi bi-exclamation-octagon\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Non retournés à date</small>
                <a href=\"";
        // line 72
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunts_retard");
        yield "\" class=\"text-decoration-none fw-semibold small text-danger\">
                    Voir les alertes <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Livres au catalogue -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Titres au catalogue</div>
                    <div class=\"stat-val text-success\">";
        // line 85
        yield (string) $this->escaper->escape((isset($context["nb_livres"]) || array_key_exists("nb_livres", $context) ? $context["nb_livres"] : (function () { throw new RuntimeError('Variable "nb_livres" does not exist.', 85, $this->source); })()), "html", null, true);
        yield "</div>
                </div>
                <div class=\"stat-icon-wrapper text-success\" style=\"background: #dcfce7;\">
                    <i class=\"bi bi-book\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Fiches référencées</small>
                <a href=\"";
        // line 93
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_livres");
        yield "\" class=\"text-decoration-none fw-semibold small text-success\">
                    Gérer <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Relances IA -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\" style=\"border-color: #d8b4fe;\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Brouillons IA en attente</div>
                    <div class=\"stat-val text-purple\" style=\"color: #8b5cf6;\">";
        // line 106
        yield (string) $this->escaper->escape((isset($context["nb_relances_attente"]) || array_key_exists("nb_relances_attente", $context) ? $context["nb_relances_attente"] : (function () { throw new RuntimeError('Variable "nb_relances_attente" does not exist.', 106, $this->source); })()), "html", null, true);
        yield "</div>
                </div>
                <div class=\"stat-icon-wrapper\" style=\"background: #f3e8ff; color: #8b5cf6;\">
                    <i class=\"bi bi-stars\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Validation humaine</small>
                <a href=\"";
        // line 114
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances");
        yield "\" class=\"text-decoration-none fw-semibold small\" style=\"color: #8b5cf6;\">
                    Examiner <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Navigation Hub -->
<div class=\"card-custom mb-4\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-grid-fill text-primary\"></i>
            <span>Modules de Gestion</span>
        </div>
        <span class=\"text-muted small\">Accès directs</span>
    </div>
    <div class=\"card-body p-4\">
        <div class=\"row g-3\">
            <div class=\"col-md-4 col-sm-6\">
                <a href=\"";
        // line 134
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunts");
        yield "\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-primary bg-opacity-10 text-primary fs-4\">
                            <i class=\"bi bi-arrow-left-right\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Emprunts & Retours</h6>
                            <p class=\"text-muted small mb-0\">Valider les prêts réservés et retours</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"";
        // line 148
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances");
        yield "\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-purple bg-opacity-10 fs-4\" style=\"background: #f3e8ff; color: #8b5cf6;\">
                            <i class=\"bi bi-robot\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Agent IA de Relance</h6>
                            <p class=\"text-muted small mb-0\">Analyser les retards et valider l\x27envoi</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"";
        // line 162
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_livres");
        yield "\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-success bg-opacity-10 text-success fs-4\">
                            <i class=\"bi bi-journal-album\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Catalogue des Livres</h6>
                            <p class=\"text-muted small mb-0\">Ajouter, modifier ou supprimer des titres</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"";
        // line 176
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_categories");
        yield "\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-warning bg-opacity-10 text-warning fs-4\">
                            <i class=\"bi bi-tags-fill\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Catégories</h6>
                            <p class=\"text-muted small mb-0\">Classification thématique</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"";
        // line 190
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_auteurs");
        yield "\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-info bg-opacity-10 text-info fs-4\">
                            <i class=\"bi bi-pen-fill\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Auteurs</h6>
                            <p class=\"text-muted small mb-0\">Répertoire des écrivains</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"";
        // line 204
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_editeurs");
        yield "\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-secondary bg-opacity-10 text-secondary fs-4\">
                            <i class=\"bi bi-building\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Éditeurs</h6>
                            <p class=\"text-muted small mb-0\">Maisons d\x27édition & coordonnées</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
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
        return "admin/dashboard.html.twig";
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
        return array (  342 => 204,  325 => 190,  308 => 176,  291 => 162,  274 => 148,  257 => 134,  234 => 114,  223 => 106,  207 => 93,  196 => 85,  180 => 72,  169 => 64,  153 => 51,  142 => 43,  122 => 26,  119 => 25,  113 => 23,  111 => 22,  105 => 19,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Dashboard Agent — Médiathèque{% endblock %}

{% block body %}
<!-- Hero Header -->
<div class=\"card-custom p-4 p-md-5 mb-4 text-white position-relative overflow-hidden\" 
     style=\"background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);\">
    <div class=\"position-relative z-1 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
        <div>
            <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-white-70 small mb-2\">
                <i class=\"bi bi-shield-check text-warning\"></i>
                <span>Espace d\x27Administration Bibliothécaire</span>
            </div>
            <h1 class=\"fw-bold mb-1\">Bienvenue sur votre Dashboard</h1>
            <p class=\"text-white-50 mb-0\">Supervisez les emprunts, gérez le catalogue et contrôlez les relances IA.</p>
        </div>
        <div class=\"d-flex gap-2\">
            <a href=\"{{ path(\x27app_admin_relances\x27) }}\" class=\"btn btn-ai-gradient\">
                <i class=\"bi bi-robot\"></i>
                <span>Relances IA</span>
                {% if nb_relances_attente > 0 %}
                    <span class=\"badge bg-white text-dark ms-1\">{{ nb_relances_attente }}</span>
                {% endif %}
            </a>
            <a href=\"{{ path(\x27app_admin_livres_new\x27) }}\" class=\"btn btn-outline-light\">
                <i class=\"bi bi-plus-lg\"></i> Nouveau Livre
            </a>
        </div>
    </div>
    <!-- Decorative background elements -->
    <div style=\"position: absolute; right: -40px; top: -40px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(99,102,241,0.25) 0%, rgba(0,0,0,0) 70%); border-radius: 50%;\"></div>
</div>

<!-- 4 Key Stat Cards -->
<div class=\"row g-3 g-md-4 mb-4\">
    <!-- Emprunts actifs -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Emprunts en cours</div>
                    <div class=\"stat-val text-primary\">{{ nb_emprunts_actifs }}</div>
                </div>
                <div class=\"stat-icon-wrapper bg-indigo-50 text-primary\" style=\"background: #e0e7ff;\">
                    <i class=\"bi bi-journal-arrow-up\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Prêts physiques actifs</small>
                <a href=\"{{ path(\x27app_admin_emprunts\x27) }}\" class=\"text-decoration-none fw-semibold small text-primary\">
                    Consulter <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- En retard -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Emprunts en retard</div>
                    <div class=\"stat-val text-danger\">{{ nb_emprunts_retard }}</div>
                </div>
                <div class=\"stat-icon-wrapper text-danger\" style=\"background: #ffe4e6;\">
                    <i class=\"bi bi-exclamation-octagon\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Non retournés à date</small>
                <a href=\"{{ path(\x27app_admin_emprunts_retard\x27) }}\" class=\"text-decoration-none fw-semibold small text-danger\">
                    Voir les alertes <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Livres au catalogue -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Titres au catalogue</div>
                    <div class=\"stat-val text-success\">{{ nb_livres }}</div>
                </div>
                <div class=\"stat-icon-wrapper text-success\" style=\"background: #dcfce7;\">
                    <i class=\"bi bi-book\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Fiches référencées</small>
                <a href=\"{{ path(\x27app_admin_livres\x27) }}\" class=\"text-decoration-none fw-semibold small text-success\">
                    Gérer <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Relances IA -->
    <div class=\"col-sm-6 col-xl-3\">
        <div class=\"stat-card\" style=\"border-color: #d8b4fe;\">
            <div class=\"d-flex justify-content-between align-items-start\">
                <div>
                    <div class=\"stat-label\">Brouillons IA en attente</div>
                    <div class=\"stat-val text-purple\" style=\"color: #8b5cf6;\">{{ nb_relances_attente }}</div>
                </div>
                <div class=\"stat-icon-wrapper\" style=\"background: #f3e8ff; color: #8b5cf6;\">
                    <i class=\"bi bi-stars\"></i>
                </div>
            </div>
            <div class=\"d-flex justify-content-between align-items-center mt-3 pt-3 border-top\">
                <small class=\"text-muted\">Validation humaine</small>
                <a href=\"{{ path(\x27app_admin_relances\x27) }}\" class=\"text-decoration-none fw-semibold small\" style=\"color: #8b5cf6;\">
                    Examiner <i class=\"bi bi-chevron-right\"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Navigation Hub -->
<div class=\"card-custom mb-4\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-grid-fill text-primary\"></i>
            <span>Modules de Gestion</span>
        </div>
        <span class=\"text-muted small\">Accès directs</span>
    </div>
    <div class=\"card-body p-4\">
        <div class=\"row g-3\">
            <div class=\"col-md-4 col-sm-6\">
                <a href=\"{{ path(\x27app_admin_emprunts\x27) }}\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-primary bg-opacity-10 text-primary fs-4\">
                            <i class=\"bi bi-arrow-left-right\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Emprunts & Retours</h6>
                            <p class=\"text-muted small mb-0\">Valider les prêts réservés et retours</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"{{ path(\x27app_admin_relances\x27) }}\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-purple bg-opacity-10 fs-4\" style=\"background: #f3e8ff; color: #8b5cf6;\">
                            <i class=\"bi bi-robot\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Agent IA de Relance</h6>
                            <p class=\"text-muted small mb-0\">Analyser les retards et valider l\x27envoi</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"{{ path(\x27app_admin_livres\x27) }}\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-success bg-opacity-10 text-success fs-4\">
                            <i class=\"bi bi-journal-album\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Catalogue des Livres</h6>
                            <p class=\"text-muted small mb-0\">Ajouter, modifier ou supprimer des titres</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"{{ path(\x27app_admin_categories\x27) }}\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-warning bg-opacity-10 text-warning fs-4\">
                            <i class=\"bi bi-tags-fill\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Catégories</h6>
                            <p class=\"text-muted small mb-0\">Classification thématique</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"{{ path(\x27app_admin_auteurs\x27) }}\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-info bg-opacity-10 text-info fs-4\">
                            <i class=\"bi bi-pen-fill\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Auteurs</h6>
                            <p class=\"text-muted small mb-0\">Répertoire des écrivains</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class=\"col-md-4 col-sm-6\">
                <a href=\"{{ path(\x27app_admin_editeurs\x27) }}\" class=\"card p-3 h-100 text-decoration-none border rounded-3 hover-shadow transition\">
                    <div class=\"d-flex align-items-center gap-3\">
                        <div class=\"rounded-3 p-3 bg-secondary bg-opacity-10 text-secondary fs-4\">
                            <i class=\"bi bi-building\"></i>
                        </div>
                        <div>
                            <h6 class=\"fw-bold mb-1 text-dark\">Éditeurs</h6>
                            <p class=\"text-muted small mb-0\">Maisons d\x27édition & coordonnées</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "admin/dashboard.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\dashboard.html.twig");
    }
}
