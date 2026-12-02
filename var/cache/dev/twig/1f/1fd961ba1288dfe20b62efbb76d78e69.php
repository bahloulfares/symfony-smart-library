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

/* etudiant/reservations.html.twig */
class __TwigTemplate_1dd70c89011b5a02f42d1cf9febb5fd4 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "etudiant/reservations.html.twig"));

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

        yield "Mes Réservations — Étudiant";
        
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
        <h2 class=\"fw-bold mb-1\">Historique de mes Réservations</h2>
        <p class=\"text-muted mb-0\">Suivez l\x27état de vos réservations passées et en cours.</p>
    </div>
    <div>
        <a href=\"";
        // line 12
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_livres");
        yield "\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-search\"></i> Réserver un autre livre
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-clock-history text-primary\"></i>
            <span>Toutes mes réservations</span>
        </div>
        <span class=\"badge bg-light text-dark border\">";
        // line 24
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["reservations"]) || array_key_exists("reservations", $context) ? $context["reservations"] : (function () { throw new RuntimeError('Variable "reservations" does not exist.', 24, $this->source); })())), "html", null, true);
        yield " au total</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date de réservation</th>
                    <th>Date d\x27expiration (24h)</th>
                    <th>Statut</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 39
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reservations"]) || array_key_exists("reservations", $context) ? $context["reservations"] : (function () { throw new RuntimeError('Variable "reservations" does not exist.', 39, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["r"]) {
            // line 40
            yield "                <tr>
                    <td>
                        <strong class=\"text-dark\">";
            // line 42
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 42)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "livre", [], "any", false, false, false, 42), "titre", [], "any", false, false, false, 42), "html", null, true)) : ("—"));
            yield "</strong>
                    </td>
                    <td>";
            // line 44
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "creLe", [], "any", false, false, false, 44), "d/m/Y à H:i"), "html", null, true);
            yield "</td>
                    <td>
                        <span class=\"badge badge-soft-warning\">
                            <i class=\"bi bi-hourglass-split\"></i> ";
            // line 47
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "expireLe", [], "any", false, false, false, 47), "d/m/Y à H:i"), "html", null, true);
            yield "
                        </span>
                    </td>
                    <td>
                        ";
            // line 51
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["r"], "statut", [], "any", false, false, false, 51) == "ACTIVE")) {
                // line 52
                yield "                            <span class=\"badge badge-soft-success\">
                                <i class=\"bi bi-check-circle-fill\"></i> Active (Prête au guichet)
                            </span>
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 55
$context["r"], "statut", [], "any", false, false, false, 55) == "HONOREE")) {
                // line 56
                yield "                            <span class=\"badge badge-soft-primary\">
                                <i class=\"bi bi-journal-check\"></i> Honorée (Emprunté)
                            </span>
                        ";
            } else {
                // line 60
                yield "                            <span class=\"badge bg-light text-muted border\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "statut", [], "any", false, false, false, 60), "html", null, true);
                yield "</span>
                        ";
            }
            // line 62
            yield "                    </td>
                    <td class=\"text-end\">
                        ";
            // line 64
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["r"], "statut", [], "any", false, false, false, 64) == "ACTIVE")) {
                // line 65
                yield "                            <form method=\"post\" action=\"";
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_etudiant_reservation_annuler", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 65)]), "html", null, true);
                yield "\" style=\"display:inline\" onsubmit=\"return confirm(\x27Annuler cette réservation ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
                // line 66
                yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("annuler-" . CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 66))), "html", null, true);
                yield "\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">
                                    <i class=\"bi bi-x-circle\"></i> Annuler
                                </button>
                            </form>
                        ";
            } else {
                // line 72
                yield "                            <span class=\"text-muted small\">—</span>
                        ";
            }
            // line 74
            yield "                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 76
        if (!$context['_iterated']) {
            // line 77
            yield "                <tr>
                    <td colspan=\"5\" class=\"text-center py-5 text-muted\">
                        <i class=\"bi bi-inbox fs-1 d-block mb-2 text-muted\"></i>
                        Vous n\x27avez effectué aucune réservation.
                    </td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['r'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 84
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
        return "etudiant/reservations.html.twig";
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
        return array (  224 => 84,  211 => 77,  209 => 76,  203 => 74,  199 => 72,  190 => 66,  185 => 65,  183 => 64,  179 => 62,  173 => 60,  167 => 56,  165 => 55,  160 => 52,  158 => 51,  151 => 47,  145 => 44,  140 => 42,  136 => 40,  131 => 39,  113 => 24,  98 => 12,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Mes Réservations — Étudiant{% endblock %}

{% block body %}
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Historique de mes Réservations</h2>
        <p class=\"text-muted mb-0\">Suivez l\x27état de vos réservations passées et en cours.</p>
    </div>
    <div>
        <a href=\"{{ path(\x27app_etudiant_livres\x27) }}\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-search\"></i> Réserver un autre livre
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-clock-history text-primary\"></i>
            <span>Toutes mes réservations</span>
        </div>
        <span class=\"badge bg-light text-dark border\">{{ reservations|length }} au total</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date de réservation</th>
                    <th>Date d\x27expiration (24h)</th>
                    <th>Statut</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            {% for r in reservations %}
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
                        {% if r.statut == \x27ACTIVE\x27 %}
                            <span class=\"badge badge-soft-success\">
                                <i class=\"bi bi-check-circle-fill\"></i> Active (Prête au guichet)
                            </span>
                        {% elseif r.statut == \x27HONOREE\x27 %}
                            <span class=\"badge badge-soft-primary\">
                                <i class=\"bi bi-journal-check\"></i> Honorée (Emprunté)
                            </span>
                        {% else %}
                            <span class=\"badge bg-light text-muted border\">{{ r.statut }}</span>
                        {% endif %}
                    </td>
                    <td class=\"text-end\">
                        {% if r.statut == \x27ACTIVE\x27 %}
                            <form method=\"post\" action=\"{{ path(\x27app_etudiant_reservation_annuler\x27, {id: r.id}) }}\" style=\"display:inline\" onsubmit=\"return confirm(\x27Annuler cette réservation ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27annuler-\x27~r.id) }}\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">
                                    <i class=\"bi bi-x-circle\"></i> Annuler
                                </button>
                            </form>
                        {% else %}
                            <span class=\"text-muted small\">—</span>
                        {% endif %}
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"5\" class=\"text-center py-5 text-muted\">
                        <i class=\"bi bi-inbox fs-1 d-block mb-2 text-muted\"></i>
                        Vous n\x27avez effectué aucune réservation.
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "etudiant/reservations.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\etudiant\\reservations.html.twig");
    }
}
