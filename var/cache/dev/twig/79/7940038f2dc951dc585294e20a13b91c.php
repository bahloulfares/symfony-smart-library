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

/* admin/emprunts/index.html.twig */
class __TwigTemplate_297e30fd95c481055f5a4aeb6100d6b4 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/emprunts/index.html.twig"));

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

        yield "Gestion des Emprunts & Retours";
        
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
        yield "<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Gestion des Emprunts & Retours</h2>
        <p class=\"text-muted mb-0\">Contrôle des prêts physiques, suivi des retours et validation des réservations.</p>
    </div>
    <div class=\"d-flex gap-2\">
        <a href=\"";
        // line 12
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunts_retard");
        yield "\" class=\"btn btn-outline-danger\">
            <i class=\"bi bi-exclamation-octagon-fill\"></i> Voir les retards
        </a>
    </div>
</div>

<!-- Section 1 : Réservations Actives en attente de retrait physique -->
<div class=\"card-custom mb-5 border-warning border-opacity-50\">
    <div class=\"card-header bg-warning bg-opacity-10 p-3 px-4 border-bottom d-flex justify-content-between align-items-center\">
        <div class=\"d-flex align-items-center gap-2\">
            <span class=\"badge bg-warning text-dark\"><i class=\"bi bi-bookmark-star-fill\"></i> Règle Métier</span>
            <span class=\"fw-bold text-dark\">Réservations actives prêtes pour retrait physique</span>
        </div>
        <span class=\"badge bg-white text-dark border\">
            ";
        // line 26
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["reservations_actives"]) || array_key_exists("reservations_actives", $context) ? $context["reservations_actives"] : (function () { throw new RuntimeError('Variable "reservations_actives" does not exist.', 26, $this->source); })())), "html", null, true);
        yield " en attente
        </span>
    </div>
    <div class=\"p-3 bg-light bg-opacity-50 border-bottom small text-muted\">
        <i class=\"bi bi-info-circle-fill text-primary me-1\"></i>
        <strong>Principe :</strong> Selon le cahier des charges, <em>un livre non réservé ne peut pas être emprunté</em>. Validez ci-dessous le prêt lorsque l\x27étudiant se présente au guichet.
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Étudiant réservataire</th>
                    <th>Réservé le</th>
                    <th>Date d\x27expiration (24h)</th>
                    <th class=\"text-end\">Action au guichet</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 46
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reservations_actives"]) || array_key_exists("reservations_actives", $context) ? $context["reservations_actives"] : (function () { throw new RuntimeError('Variable "reservations_actives" does not exist.', 46, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["r"]) {
            // line 47
            yield "                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-2\">
                            <i class=\"bi bi-book text-primary fs-5\"></i>
                            <div>
                                <strong class=\"d-block text-dark\">";
            // line 52
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 52), "titre", [], "any", false, false, false, 52), "html", null, true)) : ("—"));
            yield "</strong>
                                <small class=\"text-muted\">ISBN : ";
            // line 53
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 53)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 53), "isbn", [], "any", false, false, false, 53), "html", null, true)) : ("—"));
            yield "</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class=\"badge badge-soft-primary\">
                            <i class=\"bi bi-person-fill\"></i> ";
            // line 59
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "etudiant", [], "any", false, false, false, 59), "email", [], "any", false, false, false, 59), "html", null, true);
            yield "
                        </span>
                    </td>
                    <td>";
            // line 62
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "creLe", [], "any", false, false, false, 62), "d/m/Y à H:i"), "html", null, true);
            yield "</td>
                    <td>
                        <span class=\"badge badge-soft-warning\">
                            <i class=\"bi bi-hourglass-split\"></i> ";
            // line 65
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "expireLe", [], "any", false, false, false, 65), "d/m/Y à H:i"), "html", null, true);
            yield "
                        </span>
                    </td>
                    <td class=\"text-end\">
                        <form method=\"post\" action=\"";
            // line 69
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunt_new", ["reservationId" => CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 69)]), "html", null, true);
            yield "\" style=\"display:inline\">
                            <input type=\"hidden\" name=\"_token\" value=\"";
            // line 70
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("emprunt-" . CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 70))), "html", null, true);
            yield "\">
                            <button type=\"submit\" class=\"btn btn-sm btn-primary-gradient\">
                                <i class=\"bi bi-check2-circle\"></i> Valider le prêt physique (14j)
                            </button>
                        </form>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 77
        if (!$context['_iterated']) {
            // line 78
            yield "                <tr>
                    <td colspan=\"5\" class=\"text-center py-4 text-muted\">
                        <i class=\"bi bi-inbox fs-3 d-block mb-1 text-muted\"></i>
                        Aucune réservation active en attente de retrait.
                    </td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['r'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 85
        yield "            </tbody>
        </table>
    </div>
</div>

<!-- Section 2 : Historique de tous les emprunts -->
<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-journal-text text-primary\"></i>
            <span>Historique & Suivi des Emprunts</span>
        </div>
        <span class=\"badge bg-light text-dark border\">";
        // line 97
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["emprunts"]) || array_key_exists("emprunts", $context) ? $context["emprunts"] : (function () { throw new RuntimeError('Variable "emprunts" does not exist.', 97, $this->source); })())), "html", null, true);
        yield " au total</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Étudiant</th>
                    <th>Date d\x27emprunt</th>
                    <th>Retour prévu (14j)</th>
                    <th>Retour effectif</th>
                    <th>Statut</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 114
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["emprunts"]) || array_key_exists("emprunts", $context) ? $context["emprunts"] : (function () { throw new RuntimeError('Variable "emprunts" does not exist.', 114, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["e"]) {
            // line 115
            yield "                <tr class=\"";
            yield (string) ((((null === CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetour", [], "any", false, false, false, 115)) && (CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetourPrevue", [], "any", false, false, false, 115) < $this->extensions['Twig\Extension\CoreExtension']->convertDate()))) ? ("table-danger bg-opacity-25") : (""));
            yield "\">
                    <td>
                        <strong class=\"text-dark\">";
            // line 117
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["e"], "livre", [], "any", false, false, false, 117)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["e"], "livre", [], "any", false, false, false, 117), "titre", [], "any", false, false, false, 117), "html", null, true)) : ("—"));
            yield "</strong>
                    </td>
                    <td>";
            // line 119
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["e"], "etudiant", [], "any", false, false, false, 119), "email", [], "any", false, false, false, 119), "html", null, true);
            yield "</td>
                    <td>";
            // line 120
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateEmprunt", [], "any", false, false, false, 120), "d/m/Y"), "html", null, true);
            yield "</td>
                    <td>";
            // line 121
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetourPrevue", [], "any", false, false, false, 121), "d/m/Y"), "html", null, true);
            yield "</td>
                    <td>
                        ";
            // line 123
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetour", [], "any", false, false, false, 123)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 124
                yield "                            <span class=\"text-success\"><i class=\"bi bi-check-all\"></i> ";
                yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetour", [], "any", false, false, false, 124), "d/m/Y"), "html", null, true);
                yield "</span>
                        ";
            } else {
                // line 126
                yield "                            <span class=\"text-muted\">—</span>
                        ";
            }
            // line 128
            yield "                    </td>
                    <td>
                        ";
            // line 130
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetour", [], "any", false, false, false, 130)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 131
                yield "                            <span class=\"badge badge-soft-success\">Rendu</span>
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 132
$context["e"], "dateRetourPrevue", [], "any", false, false, false, 132) < $this->extensions['Twig\Extension\CoreExtension']->convertDate())) {
                // line 133
                yield "                            <span class=\"badge badge-soft-danger\">
                                <i class=\"bi bi-exclamation-circle-fill\"></i> Retard (";
                // line 134
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "joursRetard", [], "any", false, false, false, 134), "html", null, true);
                yield " j)
                            </span>
                        ";
            } else {
                // line 137
                yield "                            <span class=\"badge badge-soft-primary\">En cours</span>
                        ";
            }
            // line 139
            yield "                    </td>
                    <td class=\"text-end\">
                        ";
            // line 141
            if ((null === CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetour", [], "any", false, false, false, 141))) {
                // line 142
                yield "                            <form method=\"post\" action=\"";
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunt_retour", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["e"], "id", [], "any", false, false, false, 142)]), "html", null, true);
                yield "\" style=\"display:inline\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
                // line 143
                yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("retour-" . CoreExtension::getAttribute($this->env, $this->source, $context["e"], "id", [], "any", false, false, false, 143))), "html", null, true);
                yield "\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-success\">
                                    <i class=\"bi bi-box-arrow-in-down\"></i> Enregistrer retour
                                </button>
                            </form>
                        ";
            } else {
                // line 149
                yield "                            <span class=\"text-muted small\"><i class=\"bi bi-archive\"></i> Clôturé</span>
                        ";
            }
            // line 151
            yield "                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 153
        if (!$context['_iterated']) {
            // line 154
            yield "                <tr>
                    <td colspan=\"7\" class=\"text-center py-4 text-muted\">Aucun emprunt enregistré.</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['e'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 158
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
        return "admin/emprunts/index.html.twig";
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
        return array (  354 => 158,  344 => 154,  342 => 153,  336 => 151,  332 => 149,  323 => 143,  318 => 142,  316 => 141,  312 => 139,  308 => 137,  302 => 134,  299 => 133,  297 => 132,  294 => 131,  292 => 130,  288 => 128,  284 => 126,  278 => 124,  276 => 123,  271 => 121,  267 => 120,  263 => 119,  258 => 117,  252 => 115,  247 => 114,  227 => 97,  213 => 85,  200 => 78,  198 => 77,  186 => 70,  182 => 69,  175 => 65,  169 => 62,  163 => 59,  154 => 53,  150 => 52,  143 => 47,  138 => 46,  115 => 26,  98 => 12,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Gestion des Emprunts & Retours{% endblock %}

{% block body %}
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Gestion des Emprunts & Retours</h2>
        <p class=\"text-muted mb-0\">Contrôle des prêts physiques, suivi des retours et validation des réservations.</p>
    </div>
    <div class=\"d-flex gap-2\">
        <a href=\"{{ path(\x27app_admin_emprunts_retard\x27) }}\" class=\"btn btn-outline-danger\">
            <i class=\"bi bi-exclamation-octagon-fill\"></i> Voir les retards
        </a>
    </div>
</div>

<!-- Section 1 : Réservations Actives en attente de retrait physique -->
<div class=\"card-custom mb-5 border-warning border-opacity-50\">
    <div class=\"card-header bg-warning bg-opacity-10 p-3 px-4 border-bottom d-flex justify-content-between align-items-center\">
        <div class=\"d-flex align-items-center gap-2\">
            <span class=\"badge bg-warning text-dark\"><i class=\"bi bi-bookmark-star-fill\"></i> Règle Métier</span>
            <span class=\"fw-bold text-dark\">Réservations actives prêtes pour retrait physique</span>
        </div>
        <span class=\"badge bg-white text-dark border\">
            {{ reservations_actives|length }} en attente
        </span>
    </div>
    <div class=\"p-3 bg-light bg-opacity-50 border-bottom small text-muted\">
        <i class=\"bi bi-info-circle-fill text-primary me-1\"></i>
        <strong>Principe :</strong> Selon le cahier des charges, <em>un livre non réservé ne peut pas être emprunté</em>. Validez ci-dessous le prêt lorsque l\x27étudiant se présente au guichet.
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Étudiant réservataire</th>
                    <th>Réservé le</th>
                    <th>Date d\x27expiration (24h)</th>
                    <th class=\"text-end\">Action au guichet</th>
                </tr>
            </thead>
            <tbody>
            {% for r in reservations_actives %}
                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-2\">
                            <i class=\"bi bi-book text-primary fs-5\"></i>
                            <div>
                                <strong class=\"d-block text-dark\">{{ r.livre ? r.livre.titre : \x27—\x27 }}</strong>
                                <small class=\"text-muted\">ISBN : {{ r.livre ? r.livre.isbn : \x27—\x27 }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class=\"badge badge-soft-primary\">
                            <i class=\"bi bi-person-fill\"></i> {{ r.etudiant.email }}
                        </span>
                    </td>
                    <td>{{ r.creLe|date(\x27d/m/Y à H:i\x27) }}</td>
                    <td>
                        <span class=\"badge badge-soft-warning\">
                            <i class=\"bi bi-hourglass-split\"></i> {{ r.expireLe|date(\x27d/m/Y à H:i\x27) }}
                        </span>
                    </td>
                    <td class=\"text-end\">
                        <form method=\"post\" action=\"{{ path(\x27app_admin_emprunt_new\x27, {reservationId: r.id}) }}\" style=\"display:inline\">
                            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27emprunt-\x27 ~ r.id) }}\">
                            <button type=\"submit\" class=\"btn btn-sm btn-primary-gradient\">
                                <i class=\"bi bi-check2-circle\"></i> Valider le prêt physique (14j)
                            </button>
                        </form>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"5\" class=\"text-center py-4 text-muted\">
                        <i class=\"bi bi-inbox fs-3 d-block mb-1 text-muted\"></i>
                        Aucune réservation active en attente de retrait.
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>

<!-- Section 2 : Historique de tous les emprunts -->
<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-journal-text text-primary\"></i>
            <span>Historique & Suivi des Emprunts</span>
        </div>
        <span class=\"badge bg-light text-dark border\">{{ emprunts|length }} au total</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Étudiant</th>
                    <th>Date d\x27emprunt</th>
                    <th>Retour prévu (14j)</th>
                    <th>Retour effectif</th>
                    <th>Statut</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            {% for e in emprunts %}
                <tr class=\"{{ e.dateRetour is null and e.dateRetourPrevue < date() ? \x27table-danger bg-opacity-25\x27 : \x27\x27 }}\">
                    <td>
                        <strong class=\"text-dark\">{{ e.livre ? e.livre.titre : \x27—\x27 }}</strong>
                    </td>
                    <td>{{ e.etudiant.email }}</td>
                    <td>{{ e.dateEmprunt|date(\x27d/m/Y\x27) }}</td>
                    <td>{{ e.dateRetourPrevue|date(\x27d/m/Y\x27) }}</td>
                    <td>
                        {% if e.dateRetour %}
                            <span class=\"text-success\"><i class=\"bi bi-check-all\"></i> {{ e.dateRetour|date(\x27d/m/Y\x27) }}</span>
                        {% else %}
                            <span class=\"text-muted\">—</span>
                        {% endif %}
                    </td>
                    <td>
                        {% if e.dateRetour %}
                            <span class=\"badge badge-soft-success\">Rendu</span>
                        {% elseif e.dateRetourPrevue < date() %}
                            <span class=\"badge badge-soft-danger\">
                                <i class=\"bi bi-exclamation-circle-fill\"></i> Retard ({{ e.joursRetard }} j)
                            </span>
                        {% else %}
                            <span class=\"badge badge-soft-primary\">En cours</span>
                        {% endif %}
                    </td>
                    <td class=\"text-end\">
                        {% if e.dateRetour is null %}
                            <form method=\"post\" action=\"{{ path(\x27app_admin_emprunt_retour\x27, {id: e.id}) }}\" style=\"display:inline\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27retour-\x27~e.id) }}\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-success\">
                                    <i class=\"bi bi-box-arrow-in-down\"></i> Enregistrer retour
                                </button>
                            </form>
                        {% else %}
                            <span class=\"text-muted small\"><i class=\"bi bi-archive\"></i> Clôturé</span>
                        {% endif %}
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"7\" class=\"text-center py-4 text-muted\">Aucun emprunt enregistré.</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/emprunts/index.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\emprunts\\index.html.twig");
    }
}
