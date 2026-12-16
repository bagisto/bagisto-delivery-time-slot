<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Créer',
            'delete' => 'Supprimer',
            'edit' => 'Modifier',
            'index' => 'Créer',
            'manage' => 'Create & Edit',
            'settings' => 'Paramètres',
            'view' => 'Voir',
        ],

        'datagrid' => [
            'action' => 'Actions',
            'allowed-orders' => 'Commandes autorisées',
            'billed-to' => 'Facturé à',
            'customer-name' => 'Nom du client',
            'delivery-date' => 'Date de livraison',
            'delivery-day' => 'Jour de livraison',
            'delivery-orders' => 'Commandes de livraison',
            'delivery-time-from' => 'Heure de livraison de',
            'delivery-time-slots' => 'Plages horaires de livraison',
            'delivery-time-to' => 'Heure de livraison jusqu’à',
            'end-time' => 'Heure de fin',
            'guest' => 'Invité',
            'order' => 'Commande#',
            'order-id' => 'ID de la commande',
            'per-page' => 'Par page',
            'select-action' => 'Sélectionner l\'action',
            'seller-name' => 'Nom du vendeur',
            'shipped-to' => 'Expédié à',
            'start-time' => 'Heure de début',

            'status' => [
                'canceled' => 'Annulée',
                'closed' => 'Fermée',
                'completed' => 'Terminée',
                'fraud' => 'Fraude',
                'pending' => 'En attente',
                'pending-payment' => 'Paiement en attente',
                'processing' => 'En traitement',
                'title' => 'Statut',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Action',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Plages horaires de livraison administrateur',
            'back-btn' => 'Retour',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Veuillez créer des plages horaires de livraison avant de supprimer.',
            'create-failed' => 'Les plages horaires de livraison n’ont pas été créées. Veuillez remplir tous les champs.',
            'create-success' => 'Plages horaires de livraison créées avec succès.',
            'date' => 'Date',
            'day' => 'Jour',
            'day-saved' => 'Jour de livraison enregistré. Ajoutez ses créneaux horaires ci-dessous.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Êtes-vous sûr de vouloir supprimer cette plage ?',
            'delete-failed' => 'Les plages horaires de livraison n’ont pas été supprimées.',
            'delete-success' => 'Plages horaires de livraison supprimées avec succès.',
            'delivery-date-day' => 'Date/jour de livraison',
            'delivery-date-error' => 'La date et le jour ne correspondent pas',
            'delivery-orders' => 'Commandes de livraison',
            'delivery-slots' => 'Plages de livraison',
            'delivery-time' => 'Heure de livraison',
            'delivery-time-slots' => 'Plages horaires de livraison',
            'disable' => 'Désactiver',
            'edit' => 'Edit',
            'enable' => 'Activer',
            'end-time' => 'Heure de fin',
            'end-time-exception' => '*L’heure de fin doit être supérieure à l’heure de début',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Général',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Quotas',
            'save-btn' => 'Enregistrer les plages horaires',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Sélectionner une date',
            'selected-count' => ':count selected',
            'settings' => 'Paramètres',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Heure de début',
            'start-time-exception' => '*L’heure de début doit être inférieure à l’heure de fin',
            'status' => 'Statut',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Créneaux horaires',
            'title' => 'Plage horaire de livraison',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Ajouter une plage horaire',
                'delete' => 'Supprimer',
            ],

            'copy' => [
                'action' => 'Copy to…',
                'copying' => 'Copying…',
                'done' => ':copied slot(s) copied, :skipped skipped as overlapping.',
                'from' => 'Copying from',
                'same-date' => 'Pick a different date to copy to.',
                'submit' => 'Copy Slots',
                'summary' => ':count slot(s) will be copied.',
                'title' => 'Copy Slots',
                'to' => 'Copy to date',
            ],

            'datagrid' => [
                'booked' => 'Réservations',
                'slots' => 'Créneaux',
            ],

            'days' => [
                'friday' => 'Vendredi',
                'monday' => 'Lundi',
                'saturday' => 'Samedi',
                'sunday' => 'Dimanche',
                'thursday' => 'Jeudi',
                'tuesday' => 'Mardi',
                'wednesday' => 'Mercredi',
            ],

            'errors' => [
                'already-created' => 'La plage horaire de livraison a déjà été créée.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Les dates de livraison doivent être fournies dans une liste valide.',
                'delivery-date-each' => 'Chaque entrée de date de livraison est requise.',
                'delivery-date-required' => 'Au moins une date de livraison doit être sélectionnée.',
                'delivery-day-array' => 'Les jours de livraison doivent être fournis dans une liste valide.',
                'delivery-day-each' => 'Chaque entrée de jour de livraison est requise.',
                'delivery-day-required' => 'Au moins un jour de livraison doit être sélectionné.',
                'end-time-array' => 'Les heures de fin doivent être fournies dans une liste valide.',
                'end-time-each' => 'Veuillez fournir une heure de fin pour chaque plage de livraison.',
                'end-time-required' => 'L’heure de fin est requise pour chaque plage de livraison.',
                'minimum-time-required' => 'Veuillez spécifier le temps minimum de préparation avant la livraison.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Les quotas de livraison doivent être fournis dans une liste valide.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Chaque plage de livraison doit avoir une valeur de quota.',
                'quota-min' => 'Le quota doit être d’au moins 1 par plage de livraison.',
                'quota-numeric' => 'Les valeurs de quota doivent être uniquement numériques.',
                'quota-required' => 'Le quota de livraison est requis pour chaque plage horaire.',
                'start-time-array' => 'Les heures de début doivent être fournies dans une liste valide.',
                'start-time-each' => 'Veuillez fournir une heure de début pour chaque plage de livraison.',
                'start-time-error' => 'L’heure de début doit être différente pour le même jour de livraison.',
                'start-time-required' => 'L’heure de début est requise pour chaque plage de livraison.',
                'status-array' => 'Les statuts doivent être fournis dans une liste valide.',
                'status-each' => 'Chaque plage de livraison doit avoir un statut (actif/inactif).',
                'status-required' => 'Le statut est requis pour chaque plage de livraison.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Entrez le nombre de jours, ex. : 5. Et \\\\\"zéro\\\\\" sera considéré comme le jour actuel',
                'minimum-time-exception' => 'Le temps minimum requis doit être compris entre 1 et 7',
                'save' => 'Save',
                'title' => 'Nombre minimum de jours requis pour le traitement de la commande pour l’expédition',
            ],
        ],

        'emails' => [
            'dear' => 'Cher :admin_name',

            'orders' => [
                'billing-address' => 'Adresse de facturation',
                'carrier' => 'Transporteur',
                'contact' => 'Contact',
                'discount' => 'Remise',
                'excl-tax' => 'Hors taxes : ',
                'grand-total' => 'Total général',
                'name' => 'Nom',
                'payment' => 'Paiement',
                'price' => 'Prix',
                'qty' => 'Qté',
                'shipping' => 'Expédition',
                'shipping-address' => 'Adresse de livraison',
                'shipping-handling' => 'Frais d’expédition',
                'shipping-handling-excl-tax' => 'Frais d’expédition (hors taxes)',
                'shipping-handling-incl-tax' => 'Frais d’expédition (TTC)',
                'sku' => 'SKU',
                'subtotal' => 'Sous-total',
                'subtotal-excl-tax' => 'Sous-total (hors taxes)',
                'subtotal-incl-tax' => 'Sous-total (TTC)',
                'tax' => 'Taxe',
                'tracking-number' => 'Numéro de suivi : :tracking_number',

                'canceled' => [
                    'greeting' => 'Vous avez annulé la commande :order_id passée le :created_at',
                    'subject' => 'Annulation de commande',
                    'summary' => 'Résumé de la commande',
                    'title' => 'Commande annulée !',
                ],

                'created' => [
                    'greeting' => 'Vous avez une nouvelle commande :order_id passée le :created_at',
                    'subject' => 'Confirmation de nouvelle commande',
                    'summary' => 'Résumé de la commande',
                    'title' => 'Confirmation de commande !',
                ],

                'inventory-source' => [
                    'greeting' => 'Vous avez expédié la commande :order_id passée le :created_at',
                    'subject' => 'Confirmation de nouvel envoi',
                    'summary' => 'Résumé de l’envoi',
                    'title' => 'Commande expédiée !',
                ],

                'invoiced' => [
                    'greeting' => 'Votre facture #:invoice_id pour la commande :order_id créée le :created_at',
                    'subject' => 'Confirmation de nouvelle facture',
                    'summary' => 'Résumé de la facture',
                    'title' => 'Confirmation de facture !',
                ],

                'refunded' => [
                    'greeting' => 'Vous avez remboursé la commande :order_id passée le :created_at',
                    'subject' => 'Confirmation de nouveau remboursement',
                    'summary' => 'Résumé du remboursement',
                    'title' => 'Commande remboursée !',
                ],

                'shipped' => [
                    'greeting' => 'Vous avez expédié la commande :order_id passée le :created_at',
                    'subject' => 'Confirmation de nouvel envoi',
                    'summary' => 'Résumé de l’envoi',
                    'title' => 'Commande expédiée !',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Format d’affichage de l’heure',
            'display-total-days' => 'Afficher le total des jours',
            'enable' => 'Activer',
            'error-message' => 'Message d’erreur',
            'minimum-time' => 'Temps minimum requis pour le traitement de la commande',
            'success-message' => ':name enregistré avec succès.',
            'total-days-info' => 'Entrez le nombre de jours, ex. : 7',

            'delivery-time-setting' => [
                'info' => 'La plage horaire de livraison permet aux clients de sélectionner leurs plages horaires préférées pour la livraison ou les services en fonction de leur disponibilité ou commodité.',
                'title' => 'Paramètres de l’heure de livraison',
            ],

            'delivery-time-slot' => [
                'info' => 'Plage horaire de livraison.',
                'title' => 'Plage horaire de livraison',
            ],

            'setting' => [
                'info' => 'Définir les paramètres de configuration et les messages d’erreur pour le module de plage horaire de livraison.',
                'title' => 'Paramètres',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Retour',
            'create-success' => 'Code postal créé avec succès.',
            'delete-success' => 'Code postal supprimé avec succès.',
            'update-success' => 'Code postal mis à jour avec succès.',

            'create' => [
                'save-btn' => 'Enregistrer le code postal',
                'success' => 'Code postal pour plage horaire de livraison créé avec succès.',
                'title' => 'Créer un code postal pour plage horaire de livraison',
                'zip-from' => 'Code postal de',
                'zip-to' => 'Code postal jusqu’à',

                'status' => [
                    'title' => 'Statut',

                    'options' => [
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Mettre à jour le code postal',
                'title' => 'Modifier le code postal',
                'update-success' => 'Code postal mis à jour avec succès.',
                'zip-from' => 'Code postal de',
                'zip-to' => 'Code postal jusqu’à',

                'status' => [
                    'title' => 'Statut',

                    'options' => [
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Créer un nouveau',
                'title' => 'Codes postaux',

                'datagrid' => [
                    'delete' => 'Supprimer',
                    'edit' => 'Modifier',
                    'id' => 'ID',
                    'zip-from' => 'Code postal de',
                    'zip-to' => 'Code postal jusqu’à',

                    'status' => [
                        'title' => 'Statut',

                        'options' => [
                            'active' => 'Actif',
                            'inactive' => 'Inactif',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Numéro de suivi',

        'checkout' => [
            'admin' => 'Administrateur',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Jour/Date',
            'full' => 'Full',
            'message' => 'Aucune plage horaire disponible.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Vendeur',
            'shipping-method-required' => 'Le champ \\\\\"Méthode d’expédition\\\\\" est requis.',
            'slots-left' => 'left',
            'time' => 'Heure',
            'time-slots' => 'Plages horaires de livraison',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Date/jour de livraison',
                    'delivery-time' => 'Heure de livraison',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Configuration de l’heure de livraison',
            'save-btn' => 'Enregistrer',
            'title' => 'Plage horaire de livraison',
        ],

        'emails' => [
            'dear' => 'Cher :customer_name',

            'customer' => [
                'time-slots' => 'Plages horaires',
            ],

            'orders' => [
                'billing-address' => 'Adresse de facturation',
                'carrier' => 'Transporteur',
                'contact' => 'Contact',
                'delivery-time-slot' => 'Plage horaire de livraison',
                'delivery-time-slot-details' => ':date - de :start à :end (:day)',
                'discount' => 'Remise',
                'excl-tax' => 'Hors taxes : ',
                'grand-total' => 'Total général',
                'name' => 'Nom',
                'payment' => 'Paiement',
                'price' => 'Prix',
                'qty' => 'Qté',
                'shipping' => 'Expédition',
                'shipping-address' => 'Adresse de livraison',
                'shipping-handling' => 'Frais d’expédition',
                'shipping-handling-excl-tax' => 'Frais d’expédition (hors taxes)',
                'shipping-handling-incl-tax' => 'Frais d’expédition (TTC)',
                'sku' => 'SKU',
                'subtotal' => 'Sous-total',
                'subtotal-excl-tax' => 'Sous-total (hors taxes)',
                'subtotal-incl-tax' => 'Sous-total (TTC)',
                'tax' => 'Taxe',
                'tracking-number' => 'Numéro de suivi : :tracking_number',

                'canceled' => [
                    'greeting' => 'Votre commande :order_id passée le :created_at a été annulée',
                    'subject' => 'Annulation de commande',
                    'summary' => 'Résumé de la commande',
                    'title' => 'Commande annulée !',
                ],

                'commented' => [
                    'subject' => 'Nouveau commentaire ajouté',
                    'title' => 'Nouveau commentaire ajouté à votre commande :order_id passée le :created_at',
                ],

                'created' => [
                    'greeting' => 'Merci pour votre commande :order_id passée le :created_at',
                    'subject' => 'Confirmation de nouvelle commande',
                    'summary' => 'Résumé de la commande',
                    'title' => 'Confirmation de commande !',
                ],

                'invoiced' => [
                    'greeting' => 'Votre facture #:invoice_id pour la commande :order_id créée le :created_at',
                    'subject' => 'Confirmation de nouvelle facture',
                    'summary' => 'Résumé de la facture',
                    'title' => 'Confirmation de facture !',
                ],

                'refunded' => [
                    'greeting' => 'Le remboursement a été initié pour la commande :order_id passée le :created_at',
                    'subject' => 'Confirmation de nouveau remboursement',
                    'summary' => 'Résumé du remboursement',
                    'title' => 'Commande remboursée !',
                ],

                'shipped' => [
                    'greeting' => 'Votre commande :order_id passée le :created_at a été expédiée',
                    'subject' => 'Confirmation de nouvel envoi',
                    'summary' => 'Résumé de l’envoi',
                    'title' => 'Commande expédiée !',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Plages horaires de livraison disponibles',
                'check-availability' => 'Vérifier la disponibilité',
                'checking' => 'Vérification...',
                'date-day' => 'Date',
                'delivery-slot-check' => 'Vérifier la disponibilité de livraison',
                'enter-zipcode' => 'Entrez votre code postal',
                'loading-slots' => 'Chargement des plages horaires de livraison disponibles...',
                'no-slots' => 'Aucune plage horaire de livraison disponible pour cette zone.',
                'time-slots' => 'Plages horaires disponibles',
                'title' => 'Plages horaires de livraison',
                'zipcode-placeholder' => 'ex. : 123456',
            ],
        ],
    ],
];
