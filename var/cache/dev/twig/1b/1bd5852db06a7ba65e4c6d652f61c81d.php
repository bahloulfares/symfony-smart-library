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

/* admin/categories.html.twig */
class __TwigTemplate_9e4695b7fc5cf16c33aa56be22f1f21a extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/categories.html.twig"));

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

        yield "Gestion des Catégories — Médiathèque";
        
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
        <h2 class=\"fw-bold mb-1\">Catégories Thématiques</h2>
        <p class=\"text-muted mb-0\">Classement et organisation des ouvrages du catalogue.</p>
    </div>
    <div>
        <a href=\"";
        // line 12
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_categories_new");
        yield "\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-plus-lg\"></i> Nouvelle Catégorie
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-tags-fill text-primary\"></i>
            <span>Liste des catégories</span>
        </div>
        <span class=\"badge bg-light text-dark border\">";
        // line 24
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 24, $this->source); })())), "html", null, true);
        yield " catégorie(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Nom de la catégorie</th>
                    <th>Description</th>
                    <th class=\"text-end\">Actions</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 37, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["categorie"]) {
            // line 38
            yield "                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-2\">
                            <i class=\"bi bi-folder2-open text-primary fs-5\"></i>
                            <strong class=\"text-dark\">";
            // line 42
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "nom", [], "any", false, false, false, 42), "html", null, true);
            yield "</strong>
                        </div>
                    </td>
                    <td>
                        <span class=\"text-muted\">";
            // line 46
            yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "description", [], "any", true, true, false, 46)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "description", [], "any", false, false, false, 46), "—")) : ("—")), "html", null, true);
            yield "</span>
                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex gap-1\">
                            <a href=\"";
            // line 50
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_categories_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "id", [], "any", false, false, false, 50)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-outline-primary\" title=\"Modifier\">
                                <i class=\"bi bi-pencil\"></i>
                            </a>
                            <form method=\"POST\" action=\"";
            // line 53
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_categories_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "id", [], "any", false, false, false, 53)]), "html", null, true);
            yield "\" style=\"display:inline\" onsubmit=\"return confirm(\x27Confirmer la suppression de cette catégorie ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 54
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-cat-" . CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "id", [], "any", false, false, false, 54))), "html", null, true);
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
        // line 62
        if (!$context['_iterated']) {
            // line 63
            yield "                <tr>
                    <td colspan=\"3\" class=\"text-center py-4 text-muted\">Aucune catégorie enregistrée.</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['categorie'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 67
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
        return "admin/categories.html.twig";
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
        return array (  189 => 67,  179 => 63,  177 => 62,  164 => 54,  160 => 53,  154 => 50,  147 => 46,  140 => 42,  134 => 38,  129 => 37,  113 => 24,  98 => 12,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Gestion des Catégories — Médiathèque{% endblock %}

{% block body %}
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Catégories Thématiques</h2>
        <p class=\"text-muted mb-0\">Classement et organisation des ouvrages du catalogue.</p>
    </div>
    <div>
        <a href=\"{{ path(\x27app_admin_categories_new\x27) }}\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-plus-lg\"></i> Nouvelle Catégorie
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-tags-fill text-primary\"></i>
            <span>Liste des catégories</span>
        </div>
        <span class=\"badge bg-light text-dark border\">{{ categories|length }} catégorie(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Nom de la catégorie</th>
                    <th>Description</th>
                    <th class=\"text-end\">Actions</th>
                </tr>
            </thead>
            <tbody>
            {% for categorie in categories %}
                <tr>
                    <td>
                        <div class=\"d-flex align-items-center gap-2\">
                            <i class=\"bi bi-folder2-open text-primary fs-5\"></i>
                            <strong class=\"text-dark\">{{ categorie.nom }}</strong>
                        </div>
                    </td>
                    <td>
                        <span class=\"text-muted\">{{ categorie.description|default(\x27—\x27) }}</span>
                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex gap-1\">
                            <a href=\"{{ path(\x27app_admin_categories_edit\x27, {\x27id\x27: categorie.id}) }}\" class=\"btn btn-sm btn-outline-primary\" title=\"Modifier\">
                                <i class=\"bi bi-pencil\"></i>
                            </a>
                            <form method=\"POST\" action=\"{{ path(\x27app_admin_categories_delete\x27, {\x27id\x27: categorie.id}) }}\" style=\"display:inline\" onsubmit=\"return confirm(\x27Confirmer la suppression de cette catégorie ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete-cat-\x27 ~ categorie.id) }}\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\" title=\"Supprimer\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"3\" class=\"text-center py-4 text-muted\">Aucune catégorie enregistrée.</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/categories.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\categories.html.twig");
    }
}
