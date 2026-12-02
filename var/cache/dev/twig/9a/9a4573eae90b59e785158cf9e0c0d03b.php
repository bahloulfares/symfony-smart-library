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

/* admin/livres/index.html.twig */
class __TwigTemplate_85b37704b11b8733d7488ecf236cdb59 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/livres/index.html.twig"));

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

        yield "Gestion du Catalogue — Livres";
        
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
        <h2 class=\"fw-bold mb-1\">Catalogue des Ouvrages</h2>
        <p class=\"text-muted mb-0\">Gestion centralisée des fiches de livres et des stocks disponibles.</p>
    </div>
    <div>
        <a href=\"";
        // line 12
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_livres_new");
        yield "\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-plus-lg\"></i> Ajouter un livre
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-journal-bookmark text-primary\"></i>
            <span>Liste des ouvrages enregistrés</span>
        </div>
        <span class=\"badge bg-light text-dark border\">";
        // line 24
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["livres"]) || array_key_exists("livres", $context) ? $context["livres"] : (function () { throw new RuntimeError('Variable "livres" does not exist.', 24, $this->source); })())), "html", null, true);
        yield " livre(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Titre & Détails</th>
                    <th>ISBN</th>
                    <th>Auteurs</th>
                    <th>Catégorie</th>
                    <th>Éditeur</th>
                    <th>Exemplaires</th>
                    <th class=\"text-end\">Actions</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 41
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["livres"]) || array_key_exists("livres", $context) ? $context["livres"] : (function () { throw new RuntimeError('Variable "livres" does not exist.', 41, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["livre"]) {
            // line 42
            yield "                <tr>
                    <td>
                        <strong class=\"d-block text-dark\">";
            // line 44
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "titre", [], "any", false, false, false, 44), "html", null, true);
            yield "</strong>
                        <small class=\"text-muted\">Année : ";
            // line 45
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "anneePublication", [], "any", false, false, false, 45), "html", null, true);
            yield "</small>
                    </td>
                    <td>
                        <span class=\"badge bg-light text-dark border font-monospace\">";
            // line 48
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "isbn", [], "any", false, false, false, 48), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        ";
            // line 51
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "auteurs", [], "any", false, false, false, 51));
            $context['_iterated'] = false;
            foreach ($context['_seq'] as $context["_key"] => $context["a"]) {
                // line 52
                yield "                            <span class=\"badge bg-light text-muted border me-1\">";
                yield (string) $this->escaper->escape($context["a"], "html", null, true);
                yield "</span>
                        ";
                $context['_iterated'] = true;
            }
            // line 53
            if (!$context['_iterated']) {
                // line 54
                yield "                            <span class=\"text-muted\">—</span>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['a'], $context['_parent'], $context['_iterated']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 56
            yield "                    </td>
                    <td>
                        <span class=\"badge badge-soft-info\">";
            // line 58
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "categorie", [], "any", false, false, false, 58), "nom", [], "any", false, false, false, 58), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        <span class=\"text-muted small\">";
            // line 61
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "editeur", [], "any", false, false, false, 61), "nom", [], "any", false, false, false, 61), "html", null, true);
            yield "</span>
                    </td>
                    <td>
                        ";
            // line 64
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "quantite", [], "any", false, false, false, 64) > 0)) {
                // line 65
                yield "                            <span class=\"badge badge-soft-success fw-bold\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "quantite", [], "any", false, false, false, 65), "html", null, true);
                yield " dispo</span>
                        ";
            } else {
                // line 67
                yield "                            <span class=\"badge badge-soft-danger fw-bold\">0 dispo</span>
                        ";
            }
            // line 69
            yield "                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex gap-1\">
                            <a href=\"";
            // line 72
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_livres_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 72)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-outline-primary\" title=\"Modifier\">
                                <i class=\"bi bi-pencil\"></i>
                            </a>
                            <form method=\"post\" action=\"";
            // line 75
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_livres_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 75)]), "html", null, true);
            yield "\" style=\"display:inline\" onsubmit=\"return confirm(\x27Confirmer la suppression de ce livre ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 76
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-livre-" . CoreExtension::getAttribute($this->env, $this->source, $context["livre"], "id", [], "any", false, false, false, 76))), "html", null, true);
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
        // line 84
        if (!$context['_iterated']) {
            // line 85
            yield "                <tr>
                    <td colspan=\"7\" class=\"text-center py-5 text-muted\">Aucun livre au catalogue.</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['livre'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 89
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
        return "admin/livres/index.html.twig";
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
        return array (  248 => 89,  238 => 85,  236 => 84,  223 => 76,  219 => 75,  213 => 72,  208 => 69,  204 => 67,  198 => 65,  196 => 64,  190 => 61,  184 => 58,  180 => 56,  172 => 54,  170 => 53,  163 => 52,  158 => 51,  152 => 48,  146 => 45,  142 => 44,  138 => 42,  133 => 41,  113 => 24,  98 => 12,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Gestion du Catalogue — Livres{% endblock %}

{% block body %}
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Catalogue des Ouvrages</h2>
        <p class=\"text-muted mb-0\">Gestion centralisée des fiches de livres et des stocks disponibles.</p>
    </div>
    <div>
        <a href=\"{{ path(\x27app_admin_livres_new\x27) }}\" class=\"btn btn-primary-gradient\">
            <i class=\"bi bi-plus-lg\"></i> Ajouter un livre
        </a>
    </div>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-journal-bookmark text-primary\"></i>
            <span>Liste des ouvrages enregistrés</span>
        </div>
        <span class=\"badge bg-light text-dark border\">{{ livres|length }} livre(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>Titre & Détails</th>
                    <th>ISBN</th>
                    <th>Auteurs</th>
                    <th>Catégorie</th>
                    <th>Éditeur</th>
                    <th>Exemplaires</th>
                    <th class=\"text-end\">Actions</th>
                </tr>
            </thead>
            <tbody>
            {% for livre in livres %}
                <tr>
                    <td>
                        <strong class=\"d-block text-dark\">{{ livre.titre }}</strong>
                        <small class=\"text-muted\">Année : {{ livre.anneePublication }}</small>
                    </td>
                    <td>
                        <span class=\"badge bg-light text-dark border font-monospace\">{{ livre.isbn }}</span>
                    </td>
                    <td>
                        {% for a in livre.auteurs %}
                            <span class=\"badge bg-light text-muted border me-1\">{{ a }}</span>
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
                        {% if livre.quantite > 0 %}
                            <span class=\"badge badge-soft-success fw-bold\">{{ livre.quantite }} dispo</span>
                        {% else %}
                            <span class=\"badge badge-soft-danger fw-bold\">0 dispo</span>
                        {% endif %}
                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex gap-1\">
                            <a href=\"{{ path(\x27app_admin_livres_edit\x27, {id: livre.id}) }}\" class=\"btn btn-sm btn-outline-primary\" title=\"Modifier\">
                                <i class=\"bi bi-pencil\"></i>
                            </a>
                            <form method=\"post\" action=\"{{ path(\x27app_admin_livres_delete\x27, {id: livre.id}) }}\" style=\"display:inline\" onsubmit=\"return confirm(\x27Confirmer la suppression de ce livre ?\x27);\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete-livre-\x27~livre.id) }}\">
                                <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\" title=\"Supprimer\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"7\" class=\"text-center py-5 text-muted\">Aucun livre au catalogue.</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/livres/index.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\livres\\index.html.twig");
    }
}
