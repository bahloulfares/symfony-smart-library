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

/* admin/utilisateurs/index.html.twig */
class __TwigTemplate_74605d74c7b513e657f333e8c27b060b extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/utilisateurs/index.html.twig"));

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

        yield "Utilisateurs & Rôles — Admin";
        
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
        <h2 class=\"fw-bold mb-1\">Comptes Utilisateurs</h2>
        <p class=\"text-muted mb-0\">Répertoire des utilisateurs enregistrés et attribution des privilèges d\x27accès.</p>
    </div>
    <a href=\"";
        // line 11
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_utilisateurs_new");
        yield "\" class=\"btn btn-primary\">
        <i class=\"bi bi-person-plus-fill\"></i> Nouvel étudiant
    </a>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-people-fill text-primary\"></i>
            <span>Comptes enregistrés</span>
        </div>
        <span class=\"badge bg-light text-dark border\">";
        // line 22
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["utilisateurs"]) || array_key_exists("utilisateurs", $context) ? $context["utilisateurs"] : (function () { throw new RuntimeError('Variable "utilisateurs" does not exist.', 22, $this->source); })())), "html", null, true);
        yield " utilisateur(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Identifiant / Adresse Email</th>
                    <th>Rôles & Privilèges</th>
                    <th class=\"text-end\">Statut Compte</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 36
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["utilisateurs"]) || array_key_exists("utilisateurs", $context) ? $context["utilisateurs"] : (function () { throw new RuntimeError('Variable "utilisateurs" does not exist.', 36, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["u"]) {
            // line 37
            yield "                <tr>
                    <td class=\"text-muted small\">#";
            // line 38
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["u"], "id", [], "any", false, false, false, 38), "html", null, true);
            yield "</td>
                    <td>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle p-2 bg-light text-primary fs-5\">
                                <i class=\"bi bi-person-circle\"></i>
                            </div>
                            <div>
                                <strong class=\"d-block text-dark\">";
            // line 45
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["u"], "email", [], "any", false, false, false, 45), "html", null, true);
            yield "</strong>
                                <small class=\"text-muted\">Utilisateur vérifié</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        ";
            // line 51
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["u"], "roles", [], "any", false, false, false, 51));
            foreach ($context['_seq'] as $context["_key"] => $context["role"]) {
                // line 52
                yield "                            ";
                if (($context["role"] == "ROLE_AGENT")) {
                    // line 53
                    yield "                                <span class=\"badge badge-soft-warning\">
                                    <i class=\"bi bi-shield-lock-fill\"></i> Agent Bibliothécaire
                                </span>
                            ";
                } elseif ((                // line 56
$context["role"] == "ROLE_ETUDIANT")) {
                    // line 57
                    yield "                                <span class=\"badge badge-soft-primary\">
                                    <i class=\"bi bi-mortarboard-fill\"></i> Étudiant
                                </span>
                            ";
                } else {
                    // line 61
                    yield "                                <span class=\"badge bg-light text-muted border\">";
                    yield (string) $this->escaper->escape($context["role"], "html", null, true);
                    yield "</span>
                            ";
                }
                // line 63
                yield "                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['role'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 64
            yield "                    </td>
                    <td class=\"text-end\">
                        <span class=\"badge badge-soft-success\">
                            <i class=\"bi bi-check-circle-fill\"></i> Actif
                        </span>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 71
        if (!$context['_iterated']) {
            // line 72
            yield "                <tr>
                    <td colspan=\"4\" class=\"text-center py-4 text-muted\">Aucun utilisateur.</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['u'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 76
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
        return "admin/utilisateurs/index.html.twig";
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
        return array (  211 => 76,  201 => 72,  199 => 71,  188 => 64,  181 => 63,  175 => 61,  169 => 57,  167 => 56,  162 => 53,  159 => 52,  155 => 51,  146 => 45,  136 => 38,  133 => 37,  128 => 36,  111 => 22,  97 => 11,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Utilisateurs & Rôles — Admin{% endblock %}

{% block body %}
<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4\">
    <div>
        <h2 class=\"fw-bold mb-1\">Comptes Utilisateurs</h2>
        <p class=\"text-muted mb-0\">Répertoire des utilisateurs enregistrés et attribution des privilèges d\x27accès.</p>
    </div>
    <a href=\"{{ path(\x27app_admin_utilisateurs_new\x27) }}\" class=\"btn btn-primary\">
        <i class=\"bi bi-person-plus-fill\"></i> Nouvel étudiant
    </a>
</div>

<div class=\"card-custom\">
    <div class=\"card-header-clean\">
        <div class=\"d-flex align-items-center gap-2\">
            <i class=\"bi bi-people-fill text-primary\"></i>
            <span>Comptes enregistrés</span>
        </div>
        <span class=\"badge bg-light text-dark border\">{{ utilisateurs|length }} utilisateur(s)</span>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table table-custom align-middle\">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Identifiant / Adresse Email</th>
                    <th>Rôles & Privilèges</th>
                    <th class=\"text-end\">Statut Compte</th>
                </tr>
            </thead>
            <tbody>
            {% for u in utilisateurs %}
                <tr>
                    <td class=\"text-muted small\">#{{ u.id }}</td>
                    <td>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle p-2 bg-light text-primary fs-5\">
                                <i class=\"bi bi-person-circle\"></i>
                            </div>
                            <div>
                                <strong class=\"d-block text-dark\">{{ u.email }}</strong>
                                <small class=\"text-muted\">Utilisateur vérifié</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        {% for role in u.roles %}
                            {% if role == \x27ROLE_AGENT\x27 %}
                                <span class=\"badge badge-soft-warning\">
                                    <i class=\"bi bi-shield-lock-fill\"></i> Agent Bibliothécaire
                                </span>
                            {% elseif role == \x27ROLE_ETUDIANT\x27 %}
                                <span class=\"badge badge-soft-primary\">
                                    <i class=\"bi bi-mortarboard-fill\"></i> Étudiant
                                </span>
                            {% else %}
                                <span class=\"badge bg-light text-muted border\">{{ role }}</span>
                            {% endif %}
                        {% endfor %}
                    </td>
                    <td class=\"text-end\">
                        <span class=\"badge badge-soft-success\">
                            <i class=\"bi bi-check-circle-fill\"></i> Actif
                        </span>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"4\" class=\"text-center py-4 text-muted\">Aucun utilisateur.</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/utilisateurs/index.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\utilisateurs\\index.html.twig");
    }
}
