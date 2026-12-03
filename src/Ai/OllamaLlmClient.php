<?php
//Communique directement avec Ollama, sans passer par l'intégration Symfony AI.
declare(strict_types=1);

namespace App\Ai;

use App\Entity\Emprunt;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Client LLM optionnel branché sur un Ollama local.
 *
 * Si Ollama n'est pas disponible ou ne renvoie pas un JSON exploitable,
 * l'implémentation de gabarit prend le relais : l'application reste utilisable.
 */
final class OllamaLlmClient implements LlmClientInterface
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly TemplateLlmClient $fallback,
        private readonly string $endpoint,
        private readonly string $model,
    ) {
    }

    public function genererRelance(Emprunt $emprunt): array
    {
        $fallback = $this->fallback->genererRelance($emprunt);

        $prompt = sprintf(
            "Tu es l'assistant de la bibliothèque de l'ISET Sfax. " .
            "Rédige un e-mail de relance courtois et personnalisé à un étudiant. " .
            "Réponds UNIQUEMENT avec un objet JSON {\"objet\":\"...\",\"corps\":\"...\"} sans texte autour.\n" .
            "Données : étudiant=%s ; livre=%s ; date d'emprunt=%s ; date de retour prévue=%s ; retard=%d jour(s).",
            $emprunt->getEtudiant()?->getNom() ?: 'inconnu',
            $emprunt->getLivre()?->getTitre() ?? 'inconnu',
            $emprunt->getDateEmprunt()?->format('d/m/Y') ?? 'inconnue',
            $emprunt->getDateRetourPrevue()?->format('d/m/Y') ?? 'inconnue',
            $emprunt->getJoursRetard(),
        );

        try {
            $response = $this->httpClient->request('POST', $this->endpoint, [
                'json' => [
                    'model' => $this->model,
                    'stream' => false,
                    'messages' => [
                        ['role' => 'system', 'content' => 'Tu réponds uniquement en JSON valide.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                ],
                'max_duration' => 8,
            ]);

            if ($response->getStatusCode() !== 200) {
                return $fallback;
            }

            $content = $response->toArray()['message']['content'] ?? '';
            $data = json_decode($this->extractJson((string) $content), true, 512, JSON_THROW_ON_ERROR);

            if (!is_array($data) || !isset($data['objet'], $data['corps'])) {
                return $fallback;
            }

            return [
                'objet' => trim((string) $data['objet']),
                'corps' => trim((string) $data['corps']),
            ];
        } catch (\Throwable) {
            return $fallback;
        }
    }

    /**
     * Certains modèles ajoutent du texte autour du JSON : on isole le premier objet.
     */
    private function extractJson(string $content): string
    {
        $start = strpos($content, '{');
        $end = strrpos($content, '}');

        if ($start === false || $end === false || $end <= $start) {
            return $content;
        }

        return substr($content, $start, $end - $start + 1);
    }
}
