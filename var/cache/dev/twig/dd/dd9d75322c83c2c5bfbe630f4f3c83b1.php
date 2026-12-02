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

/* admin/auteurs/index.html.twig */
class __TwigTemplate_35ae1ed14e1958549407e54fa412b241 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/auteurs/index.html.twig"));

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

        yield "Gestion des Auteurs — Médiathèque";
        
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
        <h2 class=\"fw-bold mb-1\">Auteurs du Catalogue</h2>
        <p class=\"text-muted mb-0\">Répertoire des auteurs et de leurs biographies.</p>
    </div>
    <div>
        <a href=\"";
        // line 12
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_auteurs_new");
        yield "\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-plus-lg\"></i> Nouvel Auteur
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-pen-fill text-primary\"></i>
            <span>Liste des auteurs</span>
        </div>
        <span class=\"badge bg-light text-dark border\">";
        // line 24
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["auteurs"]) || array_key_exists("auteurs", $context) ? $context["auteurs"] : (function () { throw new RuntimeError('Variable "auteurs" does not exist.', 24, $this->source); })())), "html", null, true);
        yield " auteur(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Identité de l\x27auteur</th>
                    <th>Biographie succincte</th>
                    <th class=\"text-end\">Actions</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["auteurs"]) || array_key_exists("auteurs", $context) ? $context["auteurs"] : (function () { throw new RuntimeError('Variable "auteurs" does not exist.', 37, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["a"]) {
            // line 38
            yield "                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-2\">
                            <div class=\"rounded-circle p-2 bg-light text-primary\">
                                <i class=\"bi bi-person\"></i>
                            </div>
                            <strong class=\"text-dark\">";
            // line 44
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["a"], "prenom", [], "any", false, false, false, 44), "html", null, true);
            yield " ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["a"], "nom", [], "any", false, false, false, 44), "html", null, true);
            yield "</strong>
                        </div>
                    </td>
                    <td>
                        <span class=\"text-muted small\">";
            // line 48
            yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["a"], "biographie", [], "any", true, true, false, 48)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["a"], "biographie", [], "any", false, false, false, 48), "—")) : ("—")), "html", null, true);
            yield "</span>
                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex gap-1\">
                            <a href=\"";
            // line 52
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_auteurs_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["a"], "id", [], "any", false, false, false, 52)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-outline-primary\" title=\"Modifier\">
                                <i class=\"bi bi-pencil\"></i>
                            </a>
                            <form method=\"post\" action=\"";
            // line 55
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_auteurs_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["a"], "id", [], "any", false, false, false, 55)]), "html", null, true);
            yield "\" style=\"display:inline\" onsubmit=\"return confirm(\x27Confirmer la suppression ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 56
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-auteur-" . CoreExtension::getAttribute($this->env, $this->source, $context["a"], "id", [], "any", false, false, false, 56))), "html", null, true);
            yield "\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\" title=\"Supprimer\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 64
        if (!$context['_iterated']) {
            // line 65
            yield "                <tr>
                    <td colspan=\"3\" class=\"text-center py-4 text-muted\">Aucun auteur enregistré.</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['a'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 69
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
        return "admin/auteurs/index.html.twig";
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
        return array (  193 => 69,  183 => 65,  181 => 64,  168 => 56,  164 => 55,  158 => 52,  151 => 48,  142 => 44,  134 => 38,  129 => 37,  113 => 24,  98 => 12,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Gestion des Auteurs — Médiathèque{% endblock %}

{% block body %}
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Auteurs du Catalogue</h2>
        <p class=\"text-muted mb-0\">Répertoire des auteurs et de leurs biographies.</p>
    </div>
    <div>
        <a href=\"{{ path(\x27app_admin_auteurs_new\x27) }}\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-plus-lg\"></i> Nouvel Auteur
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-pen-fill text-primary\"></i>
            <span>Liste des auteurs</span>
        </div>
        <span class=\"badge bg-light text-dark border\">{{ auteurs|length }} auteur(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Identité de l\x27auteur</th>
                    <th>Biographie succincte</th>
                    <th class=\"text-end\">Actions</th>
                </tr>
            </thead>
            <tbody>
            {% for a in auteurs %}
                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-2\">
                            <div class=\"rounded-circle p-2 bg-light text-primary\">
                                <i class=\"bi bi-person\"></i>
                            </div>
                            <strong class=\"text-dark\">{{ a.prenom }} {{ a.nom }}</strong>
                        </div>
                    </td>
                    <td>
                        <span class=\"text-muted small\">{{ a.biographie|default(\x27—\x27) }}</span>
                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex gap-1\">
                            <a href=\"{{ path(\x27app_admin_auteurs_edit\x27, {id: a.id}) }}\" class=\"btn btn-sm btn-outline-primary\" title=\"Modifier\">
                                <i class=\"bi bi-pencil\"></i>
                            </a>
                            <form method=\"post\" action=\"{{ path(\x27app_admin_auteurs_delete\x27, {id: a.id}) }}\" style=\"display:inline\" onsubmit=\"return confirm(\x27Confirmer la suppression ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete-auteur-\x27 ~ a.id) }}\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\" title=\"Supprimer\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"3\" class=\"text-center py-4 text-muted\">Aucun auteur enregistré.</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/auteurs/index.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\auteurs\\index.html.twig");
    }
}
