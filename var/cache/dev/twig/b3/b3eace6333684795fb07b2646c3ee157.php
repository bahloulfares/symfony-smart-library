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

/* security/login.html.twig */
class __TwigTemplate_19eeef0232a85ed06250ad4167914aa1 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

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

        yield "Authentification — Médiathèque ISET Sfax";
        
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
        yield "<div class=\"row justify-content-center align-items-center py-4\">
    <div class=\"col-lg-10 col-xl-9\">
        <div class=\"card-custom shadow-lg border-0 overflow-hidden\">
            <div class=\"row g-0\">
                <!-- Left Column: Branding & Features -->
                <div class=\"col-md-5 d-none d-md-flex flex-column justify-content-between p-5 text-white\" 
                     style=\"background: linear-gradient(145deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);\">
                    <div>
                        <div class=\"d-inline-flex align-items-center gap-2 mb-4\">
                            <span class=\"brand-icon\" style=\"width: 44px; height: 44px; font-size: 1.3rem;\">
                                <i class=\"bi bi-book-half\"></i>
                            </span>
                            <span class=\"fs-4 fw-bold\">Biblio<span style=\"color: #a5b4fc;\">Smart</span></span>
                        </div>
                        <h3 class=\"fw-bold mb-3\">Système de Gestion Universitaire</h3>
                        <p class=\"text-white-50 small mb-4\">
                            Plateforme centralisée pour la consultation, la réservation en temps réel et le suivi intelligent des prêts d\x27ouvrages.
                        </p>
                    </div>

                    <div class=\"d-flex flex-column gap-3\">
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center\" style=\"width: 36px; height: 36px;\">
                                <i class=\"bi bi-shield-check text-warning\"></i>
                            </div>
                            <small class=\"text-white-70\">Accès sécurisé par rôles (Agent & Étudiant)</small>
                        </div>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center\" style=\"width: 36px; height: 36px;\">
                                <i class=\"bi bi-robot text-info\"></i>
                            </div>
                            <small class=\"text-white-70\">Agent IA autonome (symfony/ai-bundle + Ollama)</small>
                        </div>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center\" style=\"width: 36px; height: 36px;\">
                                <i class=\"bi bi-clock-history text-success\"></i>
                            </div>
                            <small class=\"text-white-70\">Réservation auto-expirée après 24 heures</small>
                        </div>
                    </div>

                    <div class=\"pt-4 border-top border-white border-opacity-10 text-white-50 small\">
                        ISET Sfax • Atelier Framework Web Avancé
                    </div>
                </div>

                <!-- Right Column: Login Form -->
                <div class=\"col-md-7 p-4 p-lg-5 bg-white\">
                    <div class=\"text-center text-md-start mb-4\">
                        <h3 class=\"fw-bold mb-1\">Espace de Connexion</h3>
                        <p class=\"text-muted small\">Saisissez vos identifiants institutionnels pour vous connecter.</p>
                    </div>

                    ";
        // line 59
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 59, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 60
            yield "                        <div class=\"alert alert-danger d-flex align-items-center gap-2 py-2 px-3 rounded-3 small mb-4\">
                            <i class=\"bi bi-exclamation-circle-fill fs-5\"></i>
                            <div>";
            // line 62
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 62, $this->source); })()), "messageKey", [], "any", false, false, false, 62), "html", null, true);
            yield "</div>
                        </div>
                    ";
        }
        // line 65
        yield "
                    <!-- Quick Demo Credentials Fill -->
                    <div class=\"p-3 mb-4 rounded-3 bg-light border\">
                        <div class=\"d-flex justify-content-between align-items-center mb-2\">
                            <span class=\"small fw-bold text-muted text-uppercase\" style=\"font-size: 0.72rem;\">
                                <i class=\"bi bi-lightning-charge-fill text-warning\"></i> Comptes de test (Clic rapide) :
                            </span>
                        </div>
                        <div class=\"d-flex gap-2\">
                            <button type=\"button\" class=\"btn btn-sm btn-outline-primary flex-fill\" onclick=\"fillCreds(\x27agent@biblio.tn\x27, \x27secret123\x27)\">
                                <i class=\"bi bi-shield-lock-fill\"></i> Agent
                            </button>
                            <button type=\"button\" class=\"btn btn-sm btn-outline-secondary flex-fill\" onclick=\"fillCreds(\x27etudiant1@biblio.tn\x27, \x27secret123\x27)\">
                                <i class=\"bi bi-mortarboard-fill\"></i> Étudiant 1
                            </button>
                        </div>
                    </div>

                    <form method=\"post\" action=\"";
        // line 83
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\">
                        <div class=\"mb-3\">
                            <label for=\"email\" class=\"form-label fw-semibold small text-muted\">Adresse Email</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light border-end-0 text-muted\">
                                    <i class=\"bi bi-envelope\"></i>
                                </span>
                                <input type=\"email\" id=\"email\" name=\"_username\" class=\"form-control bg-light border-start-0\" 
                                       placeholder=\"ex: agent@biblio.tn\" value=\"";
        // line 91
        yield (string) $this->escaper->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 91, $this->source); })()), "html", null, true);
        yield "\" required autofocus>
                            </div>
                        </div>

                        <div class=\"mb-4\">
                            <label for=\"password\" class=\"form-label fw-semibold small text-muted\">Mot de passe</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light border-end-0 text-muted\">
                                    <i class=\"bi bi-lock\"></i>
                                </span>
                                <input type=\"password\" id=\"password\" name=\"_password\" class=\"form-control bg-light border-start-0\" 
                                       placeholder=\"••••••••\" required>
                            </div>
                        </div>

                        <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 106
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

                        <button type=\"submit\" class=\"btn btn-primary-gradient w-100 py-2 justify-content-center mb-3\">
                            <span>Se connecter</span>
                            <i class=\"bi bi-arrow-right\"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillCreds(email, password) {
    document.getElementById(\x27email\x27).value = email;
    document.getElementById(\x27password\x27).value = password;
}
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "security/login.html.twig";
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
        return array (  206 => 106,  188 => 91,  177 => 83,  157 => 65,  151 => 62,  147 => 60,  145 => 59,  90 => 6,  80 => 5,  63 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Authentification — Médiathèque ISET Sfax{% endblock %}

{% block body %}
<div class=\"row justify-content-center align-items-center py-4\">
    <div class=\"col-lg-10 col-xl-9\">
        <div class=\"card-custom shadow-lg border-0 overflow-hidden\">
            <div class=\"row g-0\">
                <!-- Left Column: Branding & Features -->
                <div class=\"col-md-5 d-none d-md-flex flex-column justify-content-between p-5 text-white\" 
                     style=\"background: linear-gradient(145deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);\">
                    <div>
                        <div class=\"d-inline-flex align-items-center gap-2 mb-4\">
                            <span class=\"brand-icon\" style=\"width: 44px; height: 44px; font-size: 1.3rem;\">
                                <i class=\"bi bi-book-half\"></i>
                            </span>
                            <span class=\"fs-4 fw-bold\">Biblio<span style=\"color: #a5b4fc;\">Smart</span></span>
                        </div>
                        <h3 class=\"fw-bold mb-3\">Système de Gestion Universitaire</h3>
                        <p class=\"text-white-50 small mb-4\">
                            Plateforme centralisée pour la consultation, la réservation en temps réel et le suivi intelligent des prêts d\x27ouvrages.
                        </p>
                    </div>

                    <div class=\"d-flex flex-column gap-3\">
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center\" style=\"width: 36px; height: 36px;\">
                                <i class=\"bi bi-shield-check text-warning\"></i>
                            </div>
                            <small class=\"text-white-70\">Accès sécurisé par rôles (Agent & Étudiant)</small>
                        </div>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center\" style=\"width: 36px; height: 36px;\">
                                <i class=\"bi bi-robot text-info\"></i>
                            </div>
                            <small class=\"text-white-70\">Agent IA autonome (symfony/ai-bundle + Ollama)</small>
                        </div>
                        <div class=\"d-flex align-items-center gap-3\">
                            <div class=\"rounded-circle bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center\" style=\"width: 36px; height: 36px;\">
                                <i class=\"bi bi-clock-history text-success\"></i>
                            </div>
                            <small class=\"text-white-70\">Réservation auto-expirée après 24 heures</small>
                        </div>
                    </div>

                    <div class=\"pt-4 border-top border-white border-opacity-10 text-white-50 small\">
                        ISET Sfax • Atelier Framework Web Avancé
                    </div>
                </div>

                <!-- Right Column: Login Form -->
                <div class=\"col-md-7 p-4 p-lg-5 bg-white\">
                    <div class=\"text-center text-md-start mb-4\">
                        <h3 class=\"fw-bold mb-1\">Espace de Connexion</h3>
                        <p class=\"text-muted small\">Saisissez vos identifiants institutionnels pour vous connecter.</p>
                    </div>

                    {% if error %}
                        <div class=\"alert alert-danger d-flex align-items-center gap-2 py-2 px-3 rounded-3 small mb-4\">
                            <i class=\"bi bi-exclamation-circle-fill fs-5\"></i>
                            <div>{{ error.messageKey }}</div>
                        </div>
                    {% endif %}

                    <!-- Quick Demo Credentials Fill -->
                    <div class=\"p-3 mb-4 rounded-3 bg-light border\">
                        <div class=\"d-flex justify-content-between align-items-center mb-2\">
                            <span class=\"small fw-bold text-muted text-uppercase\" style=\"font-size: 0.72rem;\">
                                <i class=\"bi bi-lightning-charge-fill text-warning\"></i> Comptes de test (Clic rapide) :
                            </span>
                        </div>
                        <div class=\"d-flex gap-2\">
                            <button type=\"button\" class=\"btn btn-sm btn-outline-primary flex-fill\" onclick=\"fillCreds(\x27agent@biblio.tn\x27, \x27secret123\x27)\">
                                <i class=\"bi bi-shield-lock-fill\"></i> Agent
                            </button>
                            <button type=\"button\" class=\"btn btn-sm btn-outline-secondary flex-fill\" onclick=\"fillCreds(\x27etudiant1@biblio.tn\x27, \x27secret123\x27)\">
                                <i class=\"bi bi-mortarboard-fill\"></i> Étudiant 1
                            </button>
                        </div>
                    </div>

                    <form method=\"post\" action=\"{{ path(\x27app_login\x27) }}\">
                        <div class=\"mb-3\">
                            <label for=\"email\" class=\"form-label fw-semibold small text-muted\">Adresse Email</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light border-end-0 text-muted\">
                                    <i class=\"bi bi-envelope\"></i>
                                </span>
                                <input type=\"email\" id=\"email\" name=\"_username\" class=\"form-control bg-light border-start-0\" 
                                       placeholder=\"ex: agent@biblio.tn\" value=\"{{ last_username }}\" required autofocus>
                            </div>
                        </div>

                        <div class=\"mb-4\">
                            <label for=\"password\" class=\"form-label fw-semibold small text-muted\">Mot de passe</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light border-end-0 text-muted\">
                                    <i class=\"bi bi-lock\"></i>
                                </span>
                                <input type=\"password\" id=\"password\" name=\"_password\" class=\"form-control bg-light border-start-0\" 
                                       placeholder=\"••••••••\" required>
                            </div>
                        </div>

                        <input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token(\x27authenticate\x27) }}\">

                        <button type=\"submit\" class=\"btn btn-primary-gradient w-100 py-2 justify-content-center mb-3\">
                            <span>Se connecter</span>
                            <i class=\"bi bi-arrow-right\"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillCreds(email, password) {
    document.getElementById(\x27email\x27).value = email;
    document.getElementById(\x27password\x27).value = password;
}
</script>
{% endblock %}
", "security/login.html.twig", "D:\\Mastere2\\symfony\\MiniProjet\\biblio\\templates\\security\\login.html.twig");
    }
}
