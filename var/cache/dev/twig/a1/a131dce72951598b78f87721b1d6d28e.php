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

/* admin/emprunts/retard.html.twig */
class __TwigTemplate_17e63bfd741356bb3630faa4c443cf79 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/emprunts/retard.html.twig"));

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

        yield "Emprunts en Retard — Alertes";
        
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
        <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-danger bg-opacity-10 text-danger small mb-2\">
            <i class=\"bi bi-exclamation-octagon-fill\"></i>
            <span>Module de Surveillance des Dépassements</span>
        </div>
        <h2 class=\"fw-bold mb-1\">Emprunts Non Retournés en Retard</h2>
        <p class=\"text-muted mb-0\">Liste des livres dont l\x27échéance de prêt (14 jours) a été dépassée.</p>
    </div>
    <div class=\"d-flex gap-2\">
        <a href=\"";
        // line 16
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances");
        yield "\" class=\"btn btn-ai-gradient\">
            <i class=\"bi bi-robot\"></i> Lancer la Relance IA
        </a>
        <a href=\"";
        // line 19
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunts");
        yield "\" class=\"btn btn-outline-secondary\">
            ← Tous les emprunts
        </a>
    </div>
</div>

<div class=\"card-custom border-danger border-opacity-50\">
    <div class=\"card-header bg-danger bg-opacity-10 p-3 px-4 border-bottom d-flex justify-content-between align-items-center\">
        <span class=\"fw-bold text-danger\">
            <i class=\"bi bi-bell-fill\"></i> Lecteurs devant restituer leurs livres
        </span>
        <span class=\"badge bg-danger text-white\">";
        // line 30
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["emprunts"]) || array_key_exists("emprunts", $context) ? $context["emprunts"] : (function () { throw new RuntimeError('Variable "emprunts" does not exist.', 30, $this->source); })())), "html", null, true);
        yield " retard(s) détecté(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Emprunteur</th>
                    <th>Email</th>
                    <th>Date d\x27échéance</th>
                    <th>Jours de retard</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 46
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["emprunts"]) || array_key_exists("emprunts", $context) ? $context["emprunts"] : (function () { throw new RuntimeError('Variable "emprunts" does not exist.', 46, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["e"]) {
            // line 47
            yield "                <tr class=\"table-danger bg-opacity-10\">
                    <td>
                        <strong class=\"text-dark\">";
            // line 49
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["e"], "livre", [], "any", false, false, false, 49)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["e"], "livre", [], "any", false, false, false, 49), "titre", [], "any", false, false, false, 49), "html", null, true)) : ("—"));
            yield "</strong>
                    </td>
                    <td>
                        <span class=\"fw-semibold\">";
            // line 52
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["e"], "etudiant", [], "any", false, false, false, 52), "nomComplet", [], "any", false, false, false, 52), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        <span class=\"badge bg-light text-dark border\">";
            // line 55
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["e"], "etudiant", [], "any", false, false, false, 55), "email", [], "any", false, false, false, 55), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        <span class=\"text-danger fw-semibold\">";
            // line 58
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "dateRetourPrevue", [], "any", false, false, false, 58), "d/m/Y"), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        <span class=\"badge bg-danger text-white px-3 py-2 fs-6\">
                            +";
            // line 62
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "joursRetard", [], "any", false, false, false, 62), "html", null, true);
            yield " j
                        </span>
                    </td>
                    <td class=\"text-end\">
                        <form method=\"post\" action=\"";
            // line 66
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emprunt_retour", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["e"], "id", [], "any", false, false, false, 66)]), "html", null, true);
            yield "\" style=\"display:inline\">
                            <input type=\"hidden\" name=\"_token\" value=\"";
            // line 67
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("retour-" . CoreExtension::getAttribute($this->env, $this->source, $context["e"], "id", [], "any", false, false, false, 67))), "html", null, true);
            yield "\">
                            <button type=\"submit\" class=\"btn btn-sm btn-success\">
                                <i class=\"bi bi-box-arrow-in-down\"></i> Enregistrer retour
                            </button>
                        </form>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 74
        if (!$context['_iterated']) {
            // line 75
            yield "                <tr>
                    <td colspan=\"6\" class=\"text-center py-5 text-muted\">
                        <i class=\"bi bi-check-circle fs-1 text-success d-block mb-2\"></i>
                        Parfait ! Aucun livre n\x27est actuellement en retard.
                    </td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['e'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 82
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
        return "admin/emprunts/retard.html.twig";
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
        return array (  213 => 82,  200 => 75,  198 => 74,  186 => 67,  182 => 66,  175 => 62,  168 => 58,  162 => 55,  156 => 52,  150 => 49,  146 => 47,  141 => 46,  122 => 30,  108 => 19,  102 => 16,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Emprunts en Retard — Alertes{% endblock %}

{% block body %}
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-danger bg-opacity-10 text-danger small mb-2\">
            <i class=\"bi bi-exclamation-octagon-fill\"></i>
            <span>Module de Surveillance des Dépassements</span>
        </div>
        <h2 class=\"fw-bold mb-1\">Emprunts Non Retournés en Retard</h2>
        <p class=\"text-muted mb-0\">Liste des livres dont l\x27échéance de prêt (14 jours) a été dépassée.</p>
    </div>
    <div class=\"d-flex gap-2\">
        <a href=\"{{ path(\x27app_admin_relances\x27) }}\" class=\"btn btn-ai-gradient\">
            <i class=\"bi bi-robot\"></i> Lancer la Relance IA
        </a>
        <a href=\"{{ path(\x27app_admin_emprunts\x27) }}\" class=\"btn btn-outline-secondary\">
            ← Tous les emprunts
        </a>
    </div>
</div>

<div class=\"card-custom border-danger border-opacity-50\">
    <div class=\"card-header bg-danger bg-opacity-10 p-3 px-4 border-bottom d-flex justify-content-between align-items-center\">
        <span class=\"fw-bold text-danger\">
            <i class=\"bi bi-bell-fill\"></i> Lecteurs devant restituer leurs livres
        </span>
        <span class=\"badge bg-danger text-white\">{{ emprunts|length }} retard(s) détecté(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Emprunteur</th>
                    <th>Email</th>
                    <th>Date d\x27échéance</th>
                    <th>Jours de retard</th>
                    <th class=\"text-end\">Action</th>
                </tr>
            </thead>
            <tbody>
            {% for e in emprunts %}
                <tr class=\"table-danger bg-opacity-10\">
                    <td>
                        <strong class=\"text-dark\">{{ e.livre ? e.livre.titre : \x27—\x27 }}</strong>
                    </td>
                    <td>
                        <span class=\"fw-semibold\">{{ e.etudiant.nomComplet }}</span>
                    </td>
                    <td>
                        <span class=\"badge bg-light text-dark border\">{{ e.etudiant.email }}</span>
                    </td>
                    <td>
                        <span class=\"text-danger fw-semibold\">{{ e.dateRetourPrevue|date(\x27d/m/Y\x27) }}</span>
                    </td>
                    <td>
                        <span class=\"badge bg-danger text-white px-3 py-2 fs-6\">
                            +{{ e.joursRetard }} j
                        </span>
                    </td>
                    <td class=\"text-end\">
                        <form method=\"post\" action=\"{{ path(\x27app_admin_emprunt_retour\x27, {id: e.id}) }}\" style=\"display:inline\">
                            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27retour-\x27~e.id) }}\">
                            <button type=\"submit\" class=\"btn btn-sm btn-success\">
                                <i class=\"bi bi-box-arrow-in-down\"></i> Enregistrer retour
                            </button>
                        </form>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"6\" class=\"text-center py-5 text-muted\">
                        <i class=\"bi bi-check-circle fs-1 text-success d-block mb-2\"></i>
                        Parfait ! Aucun livre n\x27est actuellement en retard.
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/emprunts/retard.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\emprunts\\retard.html.twig");
    }
}
