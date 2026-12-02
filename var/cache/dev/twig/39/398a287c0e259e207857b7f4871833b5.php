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

/* admin/relances/index.html.twig */
class __TwigTemplate_08e8b30760b10a36b29b9e265098c5eb extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/relances/index.html.twig"));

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

        yield "Agent IA — Suivi des Emprunts & Relance";
        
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
        yield "<div class=\"card-custom p-4 mb-4 text-white\"
     style=\"background: linear-gradient(135deg, #2e1065 0%, #4c1d95 50%, #6d28d9 100%);\">
    <div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
        <div>
            <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-15 text-white small mb-2\">
                <i class=\"bi bi-stars text-warning\"></i>
                <span>Module IA • gabarit local (Ollama en option)</span>
            </div>
            <h2 class=\"fw-bold mb-1\">Agent IA de Suivi des Emprunts & Relance</h2>
            <p class=\"text-white-50 mb-0\">
                Détection des retards et rédaction d\x27e-mails personnalisés avec <strong>validation humaine obligatoire</strong> avant envoi.
            </p>
        </div>
        <div>
            <form method=\"post\" action=\"";
        // line 20
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances_analyser");
        yield "\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 21
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("analyser-relances"), "html", null, true);
        yield "\">
                <button type=\"submit\" class=\"btn btn-warning px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2\">
                    <i class=\"bi bi-cpu-fill\"></i>
                    <span>Analyser les retards avec l\x27IA</span>
                </button>
            </form>
        </div>
    </div>
</div>

<div class=\"row g-3 mb-4\">
    <div class=\"col-md-4\">
        <div class=\"p-3 bg-white rounded-3 border d-flex align-items-center gap-3\">
            <div class=\"rounded-circle p-2 bg-success bg-opacity-10 text-success fs-5\"><i class=\"bi bi-shield-lock\"></i></div>
            <div><small class=\"text-muted d-block\">Sécurité de l\x27Agent</small><strong class=\"small\">Outils en lecture seule</strong></div>
        </div>
    </div>
    <div class=\"col-md-4\">
        <div class=\"p-3 bg-white rounded-3 border d-flex align-items-center gap-3\">
            <div class=\"rounded-circle p-2 bg-primary bg-opacity-10 text-primary fs-5\"><i class=\"bi bi-person-check\"></i></div>
            <div><small class=\"text-muted d-block\">Gouvernance</small><strong class=\"small\">Validation humaine avant envoi</strong></div>
        </div>
    </div>
    <div class=\"col-md-4\">
        <div class=\"p-3 bg-white rounded-3 border d-flex align-items-center gap-3\">
            <div class=\"rounded-circle p-2 bg-warning bg-opacity-10 text-warning fs-5\"><i class=\"bi bi-bell-slash\"></i></div>
            <div><small class=\"text-muted d-block\">Anti-spam</small><strong class=\"small\">1 relance max / 3 jours</strong></div>
        </div>
    </div>
</div>

<h4 class=\"fw-bold mb-3\">
    <i class=\"bi bi-inbox-fill text-primary\"></i> Brouillons en attente de révision
    <span class=\"badge bg-primary rounded-pill ms-2\">";
        // line 54
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["brouillons"]) || array_key_exists("brouillons", $context) ? $context["brouillons"] : (function () { throw new RuntimeError('Variable "brouillons" does not exist.', 54, $this->source); })())), "html", null, true);
        yield "</span>
</h4>

";
        // line 57
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["brouillons"]) || array_key_exists("brouillons", $context) ? $context["brouillons"] : (function () { throw new RuntimeError('Variable "brouillons" does not exist.', 57, $this->source); })())) == 0)) {
            // line 58
            yield "    <div class=\"card-custom text-center py-5 px-4 mb-4\">
        <div class=\"rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-4 mb-3 text-muted mx-auto\" style=\"width:80px;height:80px;\">
            <i class=\"bi bi-check2-all fs-1 text-success\"></i>
        </div>
        <h5 class=\"fw-bold text-dark\">Aucun brouillon en attente</h5>
        <p class=\"text-muted small mb-3\">Lancez une analyse pour détecter les emprunts en retard.</p>
    </div>
";
        }
        // line 66
        yield "
<div class=\"row g-4 mb-5\">
    ";
        // line 68
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["brouillons"]) || array_key_exists("brouillons", $context) ? $context["brouillons"] : (function () { throw new RuntimeError('Variable "brouillons" does not exist.', 68, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["b"]) {
            // line 69
            yield "    <div class=\"col-12\">
        <div class=\"card-custom border shadow-sm\">
            <div class=\"card-header bg-light bg-opacity-50 border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-2\">
                <div class=\"d-flex align-items-center gap-2\">
                    <span class=\"badge badge-soft-warning\"><i class=\"bi bi-hourglass-split\"></i> ";
            // line 73
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["b"], "statut", [], "any", false, false, false, 73), "html", null, true);
            yield "</span>
                    <span class=\"badge badge-soft-danger\"><i class=\"bi bi-exclamation-triangle\"></i> Retard : ";
            // line 74
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["b"], "emprunt", [], "any", false, false, false, 74), "joursRetard", [], "any", false, false, false, 74), "html", null, true);
            yield " jour(s)</span>
                    <span class=\"badge badge-soft-primary\">";
            // line 75
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["b"], "creeLe", [], "any", false, false, false, 75), "d/m/Y H:i"), "html", null, true);
            yield "</span>
                </div>
                <div class=\"small text-muted\">Emprunt #";
            // line 77
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["b"], "emprunt", [], "any", false, false, false, 77), "id", [], "any", false, false, false, 77), "html", null, true);
            yield "</div>
            </div>
            <div class=\"card-body p-4\">
                <div class=\"row g-3 mb-4\">
                    <div class=\"col-md-6\">
                        <div class=\"p-3 rounded-3 bg-light border\">
                            <small class=\"text-muted d-block mb-1 text-uppercase fw-semibold\" style=\"font-size:.72rem;\">Destinataire</small>
                            <span class=\"fw-bold\"><i class=\"bi bi-envelope-fill text-primary me-1\"></i>";
            // line 84
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["b"], "emprunt", [], "any", false, false, false, 84), "etudiant", [], "any", false, false, false, 84), "email", [], "any", false, false, false, 84), "html", null, true);
            yield "</span>
                        </div>
                    </div>
                    <div class=\"col-md-6\">
                        <div class=\"p-3 rounded-3 bg-light border\">
                            <small class=\"text-muted d-block mb-1 text-uppercase fw-semibold\" style=\"font-size:.72rem;\">Ouvrage</small>
                            <span class=\"fw-bold\"><i class=\"bi bi-book-fill text-warning me-1\"></i>";
            // line 90
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["b"], "emprunt", [], "any", false, false, false, 90), "livre", [], "any", false, false, false, 90), "titre", [], "any", false, false, false, 90), "html", null, true);
            yield "</span>
                        </div>
                    </div>
                </div>

                <div class=\"mb-3\">
                    <label class=\"form-label fw-bold text-muted small text-uppercase\">Objet généré</label>
                    <div class=\"p-2 px-3 bg-light rounded-2 border fw-semibold\">";
            // line 97
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["b"], "objet", [], "any", false, false, false, 97), "html", null, true);
            yield "</div>
                </div>

                <form method=\"post\" action=\"";
            // line 100
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances_valider", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["b"], "id", [], "any", false, false, false, 100)]), "html", null, true);
            yield "\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 101
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("valider-" . CoreExtension::getAttribute($this->env, $this->source, $context["b"], "id", [], "any", false, false, false, 101))), "html", null, true);
            yield "\">
                    <div class=\"mb-3\">
                        <label class=\"form-label fw-bold text-muted small text-uppercase\">Contenu (relire ou modifier)</label>
                        <textarea name=\"corps\" class=\"form-control font-monospace p-3\" rows=\"7\" style=\"font-size:.92rem;line-height:1.6;\">";
            // line 104
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["b"], "corps", [], "any", false, false, false, 104), "html", null, true);
            yield "</textarea>
                    </div>
                    <button type=\"submit\" class=\"btn btn-success px-4 fw-semibold\">
                        <i class=\"bi bi-check2-circle me-1\"></i> Valider
                    </button>
                </form>

                <form method=\"post\" action=\"";
            // line 111
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances_rejeter", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["b"], "id", [], "any", false, false, false, 111)]), "html", null, true);
            yield "\" class=\"mt-3\" onsubmit=\"return confirm(\x27Confirmer le rejet de ce brouillon ?\x27);\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 112
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("rejeter-" . CoreExtension::getAttribute($this->env, $this->source, $context["b"], "id", [], "any", false, false, false, 112))), "html", null, true);
            yield "\">
                    <button type=\"submit\" class=\"btn btn-outline-danger btn-sm\">
                        <i class=\"bi bi-trash-fill me-1\"></i> Rejeter
                    </button>
                </form>
            </div>
        </div>
    </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['b'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 121
        yield "</div>

";
        // line 123
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["validees"]) || array_key_exists("validees", $context) ? $context["validees"] : (function () { throw new RuntimeError('Variable "validees" does not exist.', 123, $this->source); })())) > 0)) {
            // line 124
            yield "<h4 class=\"fw-bold mb-3\"><i class=\"bi bi-send text-success\"></i> Validées — prêtes à envoyer
    <span class=\"badge bg-success rounded-pill ms-2\">";
            // line 125
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["validees"]) || array_key_exists("validees", $context) ? $context["validees"] : (function () { throw new RuntimeError('Variable "validees" does not exist.', 125, $this->source); })())), "html", null, true);
            yield "</span>
</h4>
<div class=\"row g-4 mb-5\">
    ";
            // line 128
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["validees"]) || array_key_exists("validees", $context) ? $context["validees"] : (function () { throw new RuntimeError('Variable "validees" does not exist.', 128, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["b"]) {
                // line 129
                yield "    <div class=\"col-12\">
        <div class=\"card-custom border p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
            <div>
                <div class=\"fw-bold\">";
                // line 132
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["b"], "objet", [], "any", false, false, false, 132), "html", null, true);
                yield "</div>
                <div class=\"small text-muted\">Pour ";
                // line 133
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["b"], "emprunt", [], "any", false, false, false, 133), "etudiant", [], "any", false, false, false, 133), "email", [], "any", false, false, false, 133), "html", null, true);
                yield " — validé le ";
                yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["b"], "valideLe", [], "any", false, false, false, 133), "d/m/Y H:i"), "html", null, true);
                yield "</div>
            </div>
            <form method=\"post\" action=\"";
                // line 135
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_relances_envoyer", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["b"], "id", [], "any", false, false, false, 135)]), "html", null, true);
                yield "\">
                <input type=\"hidden\" name=\"_token\" value=\"";
                // line 136
                yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("envoyer-" . CoreExtension::getAttribute($this->env, $this->source, $context["b"], "id", [], "any", false, false, false, 136))), "html", null, true);
                yield "\">
                <button type=\"submit\" class=\"btn btn-primary-gradient\">
                    <i class=\"bi bi-send-fill me-1\"></i> Envoyer
                </button>
            </form>
        </div>
    </div>
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['b'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 144
            yield "</div>
";
        }
        // line 146
        yield "
";
        // line 147
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["envoyees"]) || array_key_exists("envoyees", $context) ? $context["envoyees"] : (function () { throw new RuntimeError('Variable "envoyees" does not exist.', 147, $this->source); })())) > 0)) {
            // line 148
            yield "<h4 class=\"fw-bold mb-3\"><i class=\"bi bi-check2-all text-muted\"></i> Relances envoyées
    <span class=\"badge bg-secondary rounded-pill ms-2\">";
            // line 149
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["envoyees"]) || array_key_exists("envoyees", $context) ? $context["envoyees"] : (function () { throw new RuntimeError('Variable "envoyees" does not exist.', 149, $this->source); })())), "html", null, true);
            yield "</span>
</h4>
<div class=\"card-custom p-3\">
    <ul class=\"list-unstyled mb-0\">
        ";
            // line 153
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["envoyees"]) || array_key_exists("envoyees", $context) ? $context["envoyees"] : (function () { throw new RuntimeError('Variable "envoyees" does not exist.', 153, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["b"]) {
                // line 154
                yield "            <li class=\"py-2 border-bottom\"><i class=\"bi bi-envelope-check text-success me-2\"></i>";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["b"], "objet", [], "any", false, false, false, 154), "html", null, true);
                yield " <span class=\"text-muted small\">— ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["b"], "emprunt", [], "any", false, false, false, 154), "etudiant", [], "any", false, false, false, 154), "email", [], "any", false, false, false, 154), "html", null, true);
                yield "</span></li>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['b'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 156
            yield "    </ul>
</div>
";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/relances/index.html.twig";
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
        return array (  355 => 156,  343 => 154,  339 => 153,  332 => 149,  329 => 148,  327 => 147,  324 => 146,  320 => 144,  305 => 136,  301 => 135,  294 => 133,  290 => 132,  285 => 129,  281 => 128,  275 => 125,  272 => 124,  270 => 123,  266 => 121,  250 => 112,  246 => 111,  236 => 104,  230 => 101,  226 => 100,  220 => 97,  210 => 90,  201 => 84,  191 => 77,  186 => 75,  182 => 74,  178 => 73,  172 => 69,  168 => 68,  164 => 66,  154 => 58,  152 => 57,  146 => 54,  110 => 21,  106 => 20,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Agent IA — Suivi des Emprunts & Relance{% endblock %}

{% block body %}
<div class=\"card-custom p-4 mb-4 text-white\"
     style=\"background: linear-gradient(135deg, #2e1065 0%, #4c1d95 50%, #6d28d9 100%);\">
    <div class=\"d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
        <div>
            <div class=\"d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-15 text-white small mb-2\">
                <i class=\"bi bi-stars text-warning\"></i>
                <span>Module IA • gabarit local (Ollama en option)</span>
            </div>
            <h2 class=\"fw-bold mb-1\">Agent IA de Suivi des Emprunts & Relance</h2>
            <p class=\"text-white-50 mb-0\">
                Détection des retards et rédaction d\x27e-mails personnalisés avec <strong>validation humaine obligatoire</strong> avant envoi.
            </p>
        </div>
        <div>
            <form method=\"post\" action=\"{{ path(\x27app_admin_relances_analyser\x27) }}\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27analyser-relances\x27) }}\">
                <button type=\"submit\" class=\"btn btn-warning px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2\">
                    <i class=\"bi bi-cpu-fill\"></i>
                    <span>Analyser les retards avec l\x27IA</span>
                </button>
            </form>
        </div>
    </div>
</div>

<div class=\"row g-3 mb-4\">
    <div class=\"col-md-4\">
        <div class=\"p-3 bg-white rounded-3 border d-flex align-items-center gap-3\">
            <div class=\"rounded-circle p-2 bg-success bg-opacity-10 text-success fs-5\"><i class=\"bi bi-shield-lock\"></i></div>
            <div><small class=\"text-muted d-block\">Sécurité de l\x27Agent</small><strong class=\"small\">Outils en lecture seule</strong></div>
        </div>
    </div>
    <div class=\"col-md-4\">
        <div class=\"p-3 bg-white rounded-3 border d-flex align-items-center gap-3\">
            <div class=\"rounded-circle p-2 bg-primary bg-opacity-10 text-primary fs-5\"><i class=\"bi bi-person-check\"></i></div>
            <div><small class=\"text-muted d-block\">Gouvernance</small><strong class=\"small\">Validation humaine avant envoi</strong></div>
        </div>
    </div>
    <div class=\"col-md-4\">
        <div class=\"p-3 bg-white rounded-3 border d-flex align-items-center gap-3\">
            <div class=\"rounded-circle p-2 bg-warning bg-opacity-10 text-warning fs-5\"><i class=\"bi bi-bell-slash\"></i></div>
            <div><small class=\"text-muted d-block\">Anti-spam</small><strong class=\"small\">1 relance max / 3 jours</strong></div>
        </div>
    </div>
</div>

<h4 class=\"fw-bold mb-3\">
    <i class=\"bi bi-inbox-fill text-primary\"></i> Brouillons en attente de révision
    <span class=\"badge bg-primary rounded-pill ms-2\">{{ brouillons|length }}</span>
</h4>

{% if brouillons|length == 0 %}
    <div class=\"card-custom text-center py-5 px-4 mb-4\">
        <div class=\"rounded-circle bg-light d-inline-flex align-items-center justify-content-center p-4 mb-3 text-muted mx-auto\" style=\"width:80px;height:80px;\">
            <i class=\"bi bi-check2-all fs-1 text-success\"></i>
        </div>
        <h5 class=\"fw-bold text-dark\">Aucun brouillon en attente</h5>
        <p class=\"text-muted small mb-3\">Lancez une analyse pour détecter les emprunts en retard.</p>
    </div>
{% endif %}

<div class=\"row g-4 mb-5\">
    {% for b in brouillons %}
    <div class=\"col-12\">
        <div class=\"card-custom border shadow-sm\">
            <div class=\"card-header bg-light bg-opacity-50 border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-2\">
                <div class=\"d-flex align-items-center gap-2\">
                    <span class=\"badge badge-soft-warning\"><i class=\"bi bi-hourglass-split\"></i> {{ b.statut }}</span>
                    <span class=\"badge badge-soft-danger\"><i class=\"bi bi-exclamation-triangle\"></i> Retard : {{ b.emprunt.joursRetard }} jour(s)</span>
                    <span class=\"badge badge-soft-primary\">{{ b.creeLe|date(\x27d/m/Y H:i\x27) }}</span>
                </div>
                <div class=\"small text-muted\">Emprunt #{{ b.emprunt.id }}</div>
            </div>
            <div class=\"card-body p-4\">
                <div class=\"row g-3 mb-4\">
                    <div class=\"col-md-6\">
                        <div class=\"p-3 rounded-3 bg-light border\">
                            <small class=\"text-muted d-block mb-1 text-uppercase fw-semibold\" style=\"font-size:.72rem;\">Destinataire</small>
                            <span class=\"fw-bold\"><i class=\"bi bi-envelope-fill text-primary me-1\"></i>{{ b.emprunt.etudiant.email }}</span>
                        </div>
                    </div>
                    <div class=\"col-md-6\">
                        <div class=\"p-3 rounded-3 bg-light border\">
                            <small class=\"text-muted d-block mb-1 text-uppercase fw-semibold\" style=\"font-size:.72rem;\">Ouvrage</small>
                            <span class=\"fw-bold\"><i class=\"bi bi-book-fill text-warning me-1\"></i>{{ b.emprunt.livre.titre }}</span>
                        </div>
                    </div>
                </div>

                <div class=\"mb-3\">
                    <label class=\"form-label fw-bold text-muted small text-uppercase\">Objet généré</label>
                    <div class=\"p-2 px-3 bg-light rounded-2 border fw-semibold\">{{ b.objet }}</div>
                </div>

                <form method=\"post\" action=\"{{ path(\x27app_admin_relances_valider\x27, {id: b.id}) }}\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27valider-\x27 ~ b.id) }}\">
                    <div class=\"mb-3\">
                        <label class=\"form-label fw-bold text-muted small text-uppercase\">Contenu (relire ou modifier)</label>
                        <textarea name=\"corps\" class=\"form-control font-monospace p-3\" rows=\"7\" style=\"font-size:.92rem;line-height:1.6;\">{{ b.corps }}</textarea>
                    </div>
                    <button type=\"submit\" class=\"btn btn-success px-4 fw-semibold\">
                        <i class=\"bi bi-check2-circle me-1\"></i> Valider
                    </button>
                </form>

                <form method=\"post\" action=\"{{ path(\x27app_admin_relances_rejeter\x27, {id: b.id}) }}\" class=\"mt-3\" onsubmit=\"return confirm(\x27Confirmer le rejet de ce brouillon ?\x27);\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27rejeter-\x27 ~ b.id) }}\">
                    <button type=\"submit\" class=\"btn btn-outline-danger btn-sm\">
                        <i class=\"bi bi-trash-fill me-1\"></i> Rejeter
                    </button>
                </form>
            </div>
        </div>
    </div>
    {% endfor %}
</div>

{% if validees|length > 0 %}
<h4 class=\"fw-bold mb-3\"><i class=\"bi bi-send text-success\"></i> Validées — prêtes à envoyer
    <span class=\"badge bg-success rounded-pill ms-2\">{{ validees|length }}</span>
</h4>
<div class=\"row g-4 mb-5\">
    {% for b in validees %}
    <div class=\"col-12\">
        <div class=\"card-custom border p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3\">
            <div>
                <div class=\"fw-bold\">{{ b.objet }}</div>
                <div class=\"small text-muted\">Pour {{ b.emprunt.etudiant.email }} — validé le {{ b.valideLe|date(\x27d/m/Y H:i\x27) }}</div>
            </div>
            <form method=\"post\" action=\"{{ path(\x27app_admin_relances_envoyer\x27, {id: b.id}) }}\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27envoyer-\x27 ~ b.id) }}\">
                <button type=\"submit\" class=\"btn btn-primary-gradient\">
                    <i class=\"bi bi-send-fill me-1\"></i> Envoyer
                </button>
            </form>
        </div>
    </div>
    {% endfor %}
</div>
{% endif %}

{% if envoyees|length > 0 %}
<h4 class=\"fw-bold mb-3\"><i class=\"bi bi-check2-all text-muted\"></i> Relances envoyées
    <span class=\"badge bg-secondary rounded-pill ms-2\">{{ envoyees|length }}</span>
</h4>
<div class=\"card-custom p-3\">
    <ul class=\"list-unstyled mb-0\">
        {% for b in envoyees %}
            <li class=\"py-2 border-bottom\"><i class=\"bi bi-envelope-check text-success me-2\"></i>{{ b.objet }} <span class=\"text-muted small\">— {{ b.emprunt.etudiant.email }}</span></li>
        {% endfor %}
    </ul>
</div>
{% endif %}
{% endblock %}
", "admin/relances/index.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\admin\\relances\\index.html.twig");
    }
}
