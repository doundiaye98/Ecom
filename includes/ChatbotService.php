<?php

declare(strict_types=1);

final class ChatbotService
{
    private const LANGS = ['fr', 'en', 'es'];

    public static function normalizeLang(?string $lang): string
    {
        $lang = strtolower(trim((string) $lang));
        return in_array($lang, self::LANGS, true) ? $lang : 'fr';
    }

    public static function config(?string $lang = null): array
    {
        $lang = self::normalizeLang($lang ?? Env::get('CHATBOT_DEFAULT_LANG', 'fr'));
        $i18n = self::i18n($lang);

        return [
            'enabled' => Env::bool('CHATBOT_ENABLED', true),
            'brandName' => Env::get('CHATBOT_BRAND_NAME', 'Native Vita'),
            'agentName' => Env::get('CHATBOT_AGENT_NAME', 'Vita'),
            'lang' => $lang,
            'languages' => [
                ['id' => 'fr', 'label' => 'FR'],
                ['id' => 'en', 'label' => 'EN'],
                ['id' => 'es', 'label' => 'ES'],
            ],
            'welcome' => $i18n['welcome'],
            'fallback' => $i18n['fallback'],
            'placeholder' => $i18n['placeholder'],
            'whatsapp' => Env::get('WHATSAPP_NUMBER', '19297258257'),
            'country' => Env::get('PAYMENT_COUNTRY', 'SN'),
            'currency' => Env::get('PAYMENT_CURRENCY', 'XOF'),
            'quickReplies' => $i18n['quickReplies'],
        ];
    }

    public static function reply(string $message, ?string $intent = null, ?string $lang = null): array
    {
        $lang = self::normalizeLang($lang);
        $text = mb_strtolower(trim($message));
        $intent = $intent ?: self::detectIntent($text);
        $i18n = self::i18n($lang);
        $responses = $i18n['responses'];

        if (!isset($responses[$intent])) {
            return [
                'text' => $i18n['fallback'],
                'intent' => 'fallback',
                'lang' => $lang,
                'quickReplies' => ['products', 'payment_wave', 'payment_orange', 'track', 'whatsapp'],
            ];
        }

        $reply = $responses[$intent];
        $reply['intent'] = $intent;
        $reply['lang'] = $lang;
        return $reply;
    }

    private static function detectIntent(string $text): string
    {
        if ($text === '' || preg_match('/^(bonjour|salut|bonsoir|hello|hi|hey|hola|buenos|buenas)\b/u', $text)) {
            return 'greeting';
        }
        if (preg_match('/wave/u', $text)) {
            return 'payment_wave';
        }
        if (preg_match('/orange|om\b|money/u', $text)) {
            return 'payment_orange';
        }
        if (preg_match('/paiement|payer|payment|pay|pagar|pago/u', $text)) {
            return 'payment';
        }
        if (preg_match('/suivi|tracking|track|commande|order|pedido|seguir/u', $text)) {
            return 'track';
        }
        if (preg_match('/livraison|delivery|shipping|entrega|env[ií]o/u', $text)) {
            return 'delivery';
        }
        if (preg_match('/produit|product|boutique|shop|catalog|catálogo|producto/u', $text)) {
            return 'products';
        }
        if (preg_match('/whatsapp|watsapp|contacter|contact|appeler|call|llamar|tel[eé]fono/u', $text)) {
            return 'whatsapp';
        }
        if (preg_match('/merci|thanks|thank|gracias/u', $text)) {
            return 'thanks';
        }
        return 'fallback';
    }

    private static function i18n(string $lang): array
    {
        $all = [
            'fr' => [
                'welcome' => 'Bonjour ! Je suis Vita, votre assistante Native Vita. Comment puis-je vous aider ?',
                'fallback' => 'Je n\'ai pas bien compris. Choisissez une option ci-dessous ou contactez-nous sur WhatsApp.',
                'placeholder' => 'Votre message…',
                'quickReplies' => [
                    ['id' => 'products', 'label' => 'Voir les produits'],
                    ['id' => 'payment_wave', 'label' => 'Payer avec Wave'],
                    ['id' => 'payment_orange', 'label' => 'Payer avec Orange Money'],
                    ['id' => 'track', 'label' => 'Suivre ma commande'],
                    ['id' => 'delivery', 'label' => 'Livraison & délais'],
                    ['id' => 'whatsapp', 'label' => 'Parler sur WhatsApp'],
                ],
                'responses' => [
                    'greeting' => [
                        'text' => 'Bonjour ! Je suis Vita, votre assistante Native Vita. Comment puis-je vous aider ?',
                        'quickReplies' => ['products', 'payment_wave', 'track', 'whatsapp'],
                    ],
                    'products' => [
                        'text' => "Découvrez notre collection de compléments premium : beauté, énergie, homme, femme et enfants.\n\nConsultez la boutique : index.php#produits",
                        'quickReplies' => ['payment_wave', 'delivery', 'whatsapp'],
                    ],
                    'payment_wave' => [
                        'text' => "Paiement Wave (Sénégal) :\n1. Ajoutez vos produits au panier\n2. Au checkout, choisissez Wave\n3. Entrez votre numéro Wave\n4. Validez sur l'application Wave",
                        'quickReplies' => ['payment_orange', 'track', 'products'],
                    ],
                    'payment_orange' => [
                        'text' => "Paiement Orange Money (Sénégal) :\n1. Ajoutez vos produits au panier\n2. Choisissez Orange Money\n3. Entrez votre numéro OM\n4. Confirmez via l'app Orange Money",
                        'quickReplies' => ['payment_wave', 'track', 'whatsapp'],
                    ],
                    'payment' => [
                        'text' => "Nous acceptons :\n• Wave\n• Orange Money\n• Paiement à la livraison\n\nLes prix s'affichent en FCFA, EUR ou USD.",
                        'quickReplies' => ['payment_wave', 'payment_orange', 'delivery'],
                    ],
                    'track' => [
                        'text' => "Pour suivre votre commande :\n1. Ouvrez espace-client.php\n2. Entrez votre N° de commande ou de suivi\n3. Consultez le statut en temps réel",
                        'quickReplies' => ['products', 'whatsapp', 'delivery'],
                    ],
                    'delivery' => [
                        'text' => "Livraison Native Vita :\n• Frais : 2 000 FCFA\n• Gratuite dès 50 000 FCFA\n• Délai : 2 à 4 jours au Sénégal",
                        'quickReplies' => ['products', 'payment_wave', 'whatsapp'],
                    ],
                    'contact' => [
                        'text' => "Contact Native Vita :\n• WhatsApp : +1 (929) 725-8257\n• Email : Silhouettevitabyfaebenediop@gmail.com\n• Formulaire sur le site",
                        'quickReplies' => ['whatsapp', 'products', 'track'],
                    ],
                    'whatsapp' => [
                        'text' => 'Je vous redirige vers WhatsApp pour un échange direct avec notre équipe.',
                        'action' => 'whatsapp',
                        'quickReplies' => ['products', 'track'],
                    ],
                    'thanks' => [
                        'text' => 'Avec plaisir ! N\'hésitez pas si vous avez d\'autres questions.',
                        'quickReplies' => ['products', 'whatsapp'],
                    ],
                ],
            ],
            'en' => [
                'welcome' => 'Hello! I\'m Vita, your Native Vita assistant. How can I help you?',
                'fallback' => 'I didn\'t quite get that. Choose an option below or reach us on WhatsApp.',
                'placeholder' => 'Your message…',
                'quickReplies' => [
                    ['id' => 'products', 'label' => 'Browse products'],
                    ['id' => 'payment_wave', 'label' => 'Pay with Wave'],
                    ['id' => 'payment_orange', 'label' => 'Pay with Orange Money'],
                    ['id' => 'track', 'label' => 'Track my order'],
                    ['id' => 'delivery', 'label' => 'Shipping & timing'],
                    ['id' => 'whatsapp', 'label' => 'Chat on WhatsApp'],
                ],
                'responses' => [
                    'greeting' => [
                        'text' => 'Hello! I\'m Vita, your Native Vita assistant. How can I help you?',
                        'quickReplies' => ['products', 'payment_wave', 'track', 'whatsapp'],
                    ],
                    'products' => [
                        'text' => "Explore our premium supplements: beauty, energy, men, women and kids.\n\nShop here: index.php#produits",
                        'quickReplies' => ['payment_wave', 'delivery', 'whatsapp'],
                    ],
                    'payment_wave' => [
                        'text' => "Wave payment (Senegal):\n1. Add products to cart\n2. Choose Wave at checkout\n3. Enter your Wave number\n4. Confirm in the Wave app",
                        'quickReplies' => ['payment_orange', 'track', 'products'],
                    ],
                    'payment_orange' => [
                        'text' => "Orange Money payment (Senegal):\n1. Add products to cart\n2. Choose Orange Money\n3. Enter your OM number\n4. Confirm in the Orange Money app",
                        'quickReplies' => ['payment_wave', 'track', 'whatsapp'],
                    ],
                    'payment' => [
                        'text' => "We accept:\n• Wave\n• Orange Money\n• Cash on delivery\n\nPrices can be shown in FCFA, EUR or USD.",
                        'quickReplies' => ['payment_wave', 'payment_orange', 'delivery'],
                    ],
                    'track' => [
                        'text' => "To track your order:\n1. Open espace-client.php\n2. Enter your order or tracking number\n3. See live status updates",
                        'quickReplies' => ['products', 'whatsapp', 'delivery'],
                    ],
                    'delivery' => [
                        'text' => "Native Vita shipping:\n• Fee: 2,000 FCFA\n• Free from 50,000 FCFA\n• Delivery: 2–4 days in Senegal",
                        'quickReplies' => ['products', 'payment_wave', 'whatsapp'],
                    ],
                    'contact' => [
                        'text' => "Contact Native Vita:\n• WhatsApp: +1 (929) 725-8257\n• Email: Silhouettevitabyfaebenediop@gmail.com\n• Contact form on the website",
                        'quickReplies' => ['whatsapp', 'products', 'track'],
                    ],
                    'whatsapp' => [
                        'text' => 'I\'ll open WhatsApp so you can chat with our team directly.',
                        'action' => 'whatsapp',
                        'quickReplies' => ['products', 'track'],
                    ],
                    'thanks' => [
                        'text' => 'You\'re welcome! Ask anytime if you need anything else.',
                        'quickReplies' => ['products', 'whatsapp'],
                    ],
                ],
            ],
            'es' => [
                'welcome' => '¡Hola! Soy Vita, tu asistente de Native Vita. ¿Cómo puedo ayudarte?',
                'fallback' => 'No entendí bien. Elige una opción abajo o contáctanos por WhatsApp.',
                'placeholder' => 'Tu mensaje…',
                'quickReplies' => [
                    ['id' => 'products', 'label' => 'Ver productos'],
                    ['id' => 'payment_wave', 'label' => 'Pagar con Wave'],
                    ['id' => 'payment_orange', 'label' => 'Pagar con Orange Money'],
                    ['id' => 'track', 'label' => 'Seguir mi pedido'],
                    ['id' => 'delivery', 'label' => 'Envío y plazos'],
                    ['id' => 'whatsapp', 'label' => 'Hablar por WhatsApp'],
                ],
                'responses' => [
                    'greeting' => [
                        'text' => '¡Hola! Soy Vita, tu asistente de Native Vita. ¿Cómo puedo ayudarte?',
                        'quickReplies' => ['products', 'payment_wave', 'track', 'whatsapp'],
                    ],
                    'products' => [
                        'text' => "Descubre nuestros complementos premium: belleza, energía, hombre, mujer y niños.\n\nTienda: index.php#produits",
                        'quickReplies' => ['payment_wave', 'delivery', 'whatsapp'],
                    ],
                    'payment_wave' => [
                        'text' => "Pago Wave (Senegal):\n1. Añade productos al carrito\n2. Elige Wave en el checkout\n3. Introduce tu número Wave\n4. Confirma en la app Wave",
                        'quickReplies' => ['payment_orange', 'track', 'products'],
                    ],
                    'payment_orange' => [
                        'text' => "Pago Orange Money (Senegal):\n1. Añade productos al carrito\n2. Elige Orange Money\n3. Introduce tu número OM\n4. Confirma en la app Orange Money",
                        'quickReplies' => ['payment_wave', 'track', 'whatsapp'],
                    ],
                    'payment' => [
                        'text' => "Aceptamos:\n• Wave\n• Orange Money\n• Pago contra entrega\n\nLos precios se muestran en FCFA, EUR o USD.",
                        'quickReplies' => ['payment_wave', 'payment_orange', 'delivery'],
                    ],
                    'track' => [
                        'text' => "Para seguir tu pedido:\n1. Abre espace-client.php\n2. Introduce tu N° de pedido o seguimiento\n3. Consulta el estado en tiempo real",
                        'quickReplies' => ['products', 'whatsapp', 'delivery'],
                    ],
                    'delivery' => [
                        'text' => "Envío Native Vita:\n• Gastos: 2 000 FCFA\n• Gratis desde 50 000 FCFA\n• Plazo: 2 a 4 días en Senegal",
                        'quickReplies' => ['products', 'payment_wave', 'whatsapp'],
                    ],
                    'contact' => [
                        'text' => "Contacto Native Vita:\n• WhatsApp: +1 (929) 725-8257\n• Email: Silhouettevitabyfaebenediop@gmail.com\n• Formulario en el sitio",
                        'quickReplies' => ['whatsapp', 'products', 'track'],
                    ],
                    'whatsapp' => [
                        'text' => 'Te redirijo a WhatsApp para hablar directamente con nuestro equipo.',
                        'action' => 'whatsapp',
                        'quickReplies' => ['products', 'track'],
                    ],
                    'thanks' => [
                        'text' => '¡Con gusto! Pregunta cuando quieras si necesitas algo más.',
                        'quickReplies' => ['products', 'whatsapp'],
                    ],
                ],
            ],
        ];

        return $all[$lang] ?? $all['fr'];
    }
}
