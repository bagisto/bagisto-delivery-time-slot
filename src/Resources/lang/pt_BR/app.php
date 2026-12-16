<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Criar',
            'delete' => 'Excluir',
            'edit' => 'Editar',
            'index' => 'Criar',
            'manage' => 'Create & Edit',
            'settings' => 'Configurações',
            'view' => 'Visualizar',
        ],

        'datagrid' => [
            'action' => 'Ações',
            'allowed-orders' => 'Pedidos Permitidos',
            'billed-to' => 'Faturado Para',
            'customer-name' => 'Nome do Cliente',
            'delivery-date' => 'Data de Entrega',
            'delivery-day' => 'Dia de Entrega',
            'delivery-orders' => 'Pedidos de Entrega',
            'delivery-time-from' => 'Horário de Entrega Inicial',
            'delivery-time-slots' => 'Faixas de Horário de Entrega',
            'delivery-time-to' => 'Horário de Entrega Final',
            'end-time' => 'Hora de Término',
            'guest' => 'Convidado',
            'order' => 'Pedido#',
            'order-id' => 'ID do Pedido',
            'per-page' => 'Por página',
            'select-action' => 'Selecionar uma ação',
            'seller-name' => 'Nome do Vendedor',
            'shipped-to' => 'Enviado Para',
            'start-time' => 'Hora de Início',

            'status' => [
                'canceled' => 'Cancelado',
                'closed' => 'Fechado',
                'completed' => 'Concluído',
                'fraud' => 'Fraude',
                'pending' => 'Pendente',
                'pending-payment' => 'Pagamento Pendente',
                'processing' => 'Processando',
                'title' => 'Status',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Ação',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Faixas de Horário de Entrega do Administrador',
            'back-btn' => 'Voltar',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Crie faixas de horário de entrega antes de excluir.',
            'create-failed' => 'Faixas de Horário de Entrega não criadas. Preencha todos os campos.',
            'create-success' => 'Faixas de Horário de Entrega criadas com sucesso.',
            'date' => 'Date',
            'day' => 'Dia',
            'day-saved' => 'Dia de entrega salvo. Adicione os horários abaixo.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Tem certeza de que deseja excluir esta faixa?',
            'delete-failed' => 'Faixas de Horário de Entrega não excluídas.',
            'delete-success' => 'Faixas de Horário de Entrega excluídas com sucesso.',
            'delivery-date-day' => 'Data/Dia de Entrega',
            'delivery-date-error' => 'A data e o dia não correspondem',
            'delivery-orders' => 'Pedidos de Entrega',
            'delivery-slots' => 'Faixas de Entrega',
            'delivery-time' => 'Horário de Entrega',
            'delivery-time-slots' => 'Faixas de Horário de Entrega',
            'disable' => 'Desativar',
            'edit' => 'Edit',
            'enable' => 'Ativar',
            'end-time' => 'Hora de Término',
            'end-time-exception' => '*A hora de término deve ser maior que a hora de início',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Geral',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Cotas',
            'save-btn' => 'Salvar Faixas de Horário',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Selecionar Data',
            'selected-count' => ':count selected',
            'settings' => 'Configurações',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Hora de Início',
            'start-time-exception' => '*A hora de início deve ser menor que a hora de término',
            'status' => 'Status',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Horários',
            'title' => 'Faixa de Horário de Entrega',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Adicionar Faixa de Horário',
                'delete' => 'Excluir',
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
                'booked' => 'Reservas',
                'slots' => 'Horários',
            ],

            'days' => [
                'friday' => 'Sexta-feira',
                'monday' => 'Segunda-feira',
                'saturday' => 'Sábado',
                'sunday' => 'Domingo',
                'thursday' => 'Quinta-feira',
                'tuesday' => 'Terça-feira',
                'wednesday' => 'Quarta-feira',
            ],

            'errors' => [
                'already-created' => 'Faixa de Horário de Entrega já criada.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'As datas de entrega devem ser fornecidas em uma lista válida.',
                'delivery-date-each' => 'Cada entrada de data de entrega é obrigatória.',
                'delivery-date-required' => 'Pelo menos uma data de entrega deve ser selecionada.',
                'delivery-day-array' => 'Os dias de entrega devem ser fornecidos em uma lista válida.',
                'delivery-day-each' => 'Cada entrada de dia de entrega é obrigatória.',
                'delivery-day-required' => 'Pelo menos um dia de entrega deve ser selecionado.',
                'end-time-array' => 'As horas de término devem ser fornecidas em uma lista válida.',
                'end-time-each' => 'Forneça uma hora de término para cada faixa de entrega.',
                'end-time-required' => 'A hora de término é obrigatória para cada faixa de entrega.',
                'minimum-time-required' => 'Especifique o tempo mínimo de preparação antes da entrega.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'As cotas de entrega devem ser fornecidas em uma lista válida.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Cada faixa de entrega deve ter um valor de cota.',
                'quota-min' => 'A cota deve ser pelo menos 1 por faixa de entrega.',
                'quota-numeric' => 'Os valores de cota devem ser apenas números.',
                'quota-required' => 'A cota de entrega é obrigatória para cada faixa de horário.',
                'start-time-array' => 'As horas de início devem ser fornecidas em uma lista válida.',
                'start-time-each' => 'Forneça uma hora de início para cada faixa de entrega.',
                'start-time-error' => 'A hora de início deve ser diferente para o mesmo dia de entrega.',
                'start-time-required' => 'A hora de início é obrigatória para cada faixa de entrega.',
                'status-array' => 'Os status devem ser fornecidos em uma lista válida.',
                'status-each' => 'Cada faixa de entrega deve ter um status (ativo/inativo).',
                'status-required' => 'O status é obrigatório para cada faixa de entrega.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Digite o número de dias, ex.: 5. E \\\\\"zero\\\\\" será considerado como o dia atual',
                'minimum-time-exception' => 'O tempo mínimo necessário deve estar entre 1 e 7',
                'save' => 'Save',
                'title' => 'Dias mínimos necessários para processamento de pedidos para envio',
            ],
        ],

        'emails' => [
            'dear' => 'Prezado(a) :admin_name',

            'orders' => [
                'billing-address' => 'Endereço de Cobrança',
                'carrier' => 'Transportadora',
                'contact' => 'Contato',
                'discount' => 'Desconto',
                'excl-tax' => 'Excl. Imposto: ',
                'grand-total' => 'Total Geral',
                'name' => 'Nome',
                'payment' => 'Pagamento',
                'price' => 'Preço',
                'qty' => 'Qtd',
                'shipping' => 'Envio',
                'shipping-address' => 'Endereço de Entrega',
                'shipping-handling' => 'Manuseio de Envio',
                'shipping-handling-excl-tax' => 'Manuseio de Envio (Excl. Imposto)',
                'shipping-handling-incl-tax' => 'Manuseio de Envio (Incl. Imposto)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (Excl. Imposto)',
                'subtotal-incl-tax' => 'Subtotal (Incl. Imposto)',
                'tax' => 'Imposto',
                'tracking-number' => 'Número de Rastreamento: :tracking_number',

                'canceled' => [
                    'greeting' => 'Você cancelou o pedido :order_id realizado em :created_at',
                    'subject' => 'Novo Pedido Cancelado',
                    'summary' => 'Resumo do Pedido',
                    'title' => 'Pedido Cancelado!',
                ],

                'created' => [
                    'greeting' => 'Você tem um novo pedido :order_id realizado em :created_at',
                    'subject' => 'Confirmação de Novo Pedido',
                    'summary' => 'Resumo do Pedido',
                    'title' => 'Confirmação de Pedido!',
                ],

                'inventory-source' => [
                    'greeting' => 'Você enviou o pedido :order_id realizado em :created_at',
                    'subject' => 'Confirmação de Novo Envio',
                    'summary' => 'Resumo do Envio',
                    'title' => 'Pedido Enviado!',
                ],

                'invoiced' => [
                    'greeting' => 'Sua fatura #:invoice_id para o pedido :order_id criado em :created_at',
                    'subject' => 'Confirmação de Nova Fatura',
                    'summary' => 'Resumo da Fatura',
                    'title' => 'Confirmação de Fatura!',
                ],

                'refunded' => [
                    'greeting' => 'Você reembolsou o pedido :order_id realizado em :created_at',
                    'subject' => 'Confirmação de Novo Reembolso',
                    'summary' => 'Resumo do Reembolso',
                    'title' => 'Pedido Reembolsado!',
                ],

                'shipped' => [
                    'greeting' => 'Você enviou o pedido :order_id realizado em :created_at',
                    'subject' => 'Confirmação de Novo Envio',
                    'summary' => 'Resumo do Envio',
                    'title' => 'Pedido Enviado!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Formato de Exibição de Horário',
            'display-total-days' => 'Exibir Total de Dias',
            'enable' => 'Ativar',
            'error-message' => 'Mensagem de Erro',
            'minimum-time' => 'Tempo Mínimo Necessário no Processamento de Pedidos',
            'success-message' => ':name Salvo com sucesso.',
            'total-days-info' => 'Digite o número de dias, ex.: 7',

            'delivery-time-setting' => [
                'info' => 'A faixa de horário de entrega permite que os clientes selecionem seus horários preferidos para entrega ou serviços com base em sua disponibilidade ou conveniência.',
                'title' => 'Configuração de Horário de Entrega',
            ],

            'delivery-time-slot' => [
                'info' => 'Faixa de Horário de Entrega.',
                'title' => 'Faixa de Horário de Entrega',
            ],

            'setting' => [
                'info' => 'Definir configurações e mensagens de erro para o módulo de Faixa de Horário de Entrega.',
                'title' => 'Configurações',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Voltar',
            'create-success' => 'CEP criado com sucesso.',
            'delete-success' => 'CEP excluído com sucesso.',
            'update-success' => 'CEP atualizado com sucesso.',

            'create' => [
                'save-btn' => 'Salvar CEP',
                'success' => 'CEP para Faixa de Horário de Entrega criado com sucesso.',
                'title' => 'Criar CEP para Faixa de Horário de Entrega',
                'zip-from' => 'CEP Inicial',
                'zip-to' => 'CEP Final',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Ativo',
                        'inactive' => 'Inativo',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Atualizar CEP',
                'title' => 'Editar CEP',
                'update-success' => 'CEP atualizado com sucesso.',
                'zip-from' => 'CEP Inicial',
                'zip-to' => 'CEP Final',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Ativo',
                        'inactive' => 'Inativo',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Criar Novo',
                'title' => 'CEPs',

                'datagrid' => [
                    'delete' => 'Excluir',
                    'edit' => 'Editar',
                    'id' => 'ID',
                    'zip-from' => 'CEP Inicial',
                    'zip-to' => 'CEP Final',

                    'status' => [
                        'title' => 'Status',

                        'options' => [
                            'active' => 'Ativo',
                            'inactive' => 'Inativo',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Número de Rastreamento',

        'checkout' => [
            'admin' => 'Administrador',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Dia/Data',
            'full' => 'Full',
            'message' => 'Nenhuma faixa de horário disponível.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Vendedor',
            'shipping-method-required' => 'O campo \\\\\"Método de Envio\\\\\" é obrigatório.',
            'slots-left' => 'left',
            'time' => 'Horário',
            'time-slots' => 'Faixas de Horário de Entrega',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Data/Dia de Entrega',
                    'delivery-time' => 'Horário de Entrega',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Configuração de Horário de Entrega',
            'save-btn' => 'Salvar',
            'title' => 'Faixa de Horário de Entrega',
        ],

        'emails' => [
            'dear' => 'Prezado(a) :customer_name',

            'customer' => [
                'time-slots' => 'Faixas de Horário',
            ],

            'orders' => [
                'billing-address' => 'Endereço de Cobrança',
                'carrier' => 'Transportadora',
                'contact' => 'Contato',
                'delivery-time-slot' => 'Faixa de Horário de Entrega',
                'delivery-time-slot-details' => ':date - das :start às :end (:day)',
                'discount' => 'Desconto',
                'excl-tax' => 'Excl. Imposto: ',
                'grand-total' => 'Total Geral',
                'name' => 'Nome',
                'payment' => 'Pagamento',
                'price' => 'Preço',
                'qty' => 'Qtd',
                'shipping' => 'Envio',
                'shipping-address' => 'Endereço de Entrega',
                'shipping-handling' => 'Manuseio de Envio',
                'shipping-handling-excl-tax' => 'Manuseio de Envio (Excl. Imposto)',
                'shipping-handling-incl-tax' => 'Manuseio de Envio (Incl. Imposto)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (Excl. Imposto)',
                'subtotal-incl-tax' => 'Subtotal (Incl. Imposto)',
                'tax' => 'Imposto',
                'tracking-number' => 'Número de Rastreamento: :tracking_number',

                'canceled' => [
                    'greeting' => 'Seu pedido :order_id realizado em :created_at foi cancelado',
                    'subject' => 'Novo Pedido Cancelado',
                    'summary' => 'Resumo do Pedido',
                    'title' => 'Pedido Cancelado!',
                ],

                'commented' => [
                    'subject' => 'Novo Comentário Adicionado',
                    'title' => 'Novo comentário adicionado ao seu pedido :order_id realizado em :created_at',
                ],

                'created' => [
                    'greeting' => 'Obrigado pelo seu pedido :order_id realizado em :created_at',
                    'subject' => 'Confirmação de Novo Pedido',
                    'summary' => 'Resumo do Pedido',
                    'title' => 'Confirmação de Pedido!',
                ],

                'invoiced' => [
                    'greeting' => 'Sua fatura #:invoice_id para o pedido :order_id criado em :created_at',
                    'subject' => 'Confirmação de Nova Fatura',
                    'summary' => 'Resumo da Fatura',
                    'title' => 'Confirmação de Fatura!',
                ],

                'refunded' => [
                    'greeting' => 'O reembolso foi iniciado para o pedido :order_id realizado em :created_at',
                    'subject' => 'Confirmação de Novo Reembolso',
                    'summary' => 'Resumo do Reembolso',
                    'title' => 'Pedido Reembolsado!',
                ],

                'shipped' => [
                    'greeting' => 'Seu pedido :order_id realizado em :created_at foi enviado',
                    'subject' => 'Confirmação de Novo Envio',
                    'summary' => 'Resumo do Envio',
                    'title' => 'Pedido Enviado!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Faixas de Entrega Disponíveis',
                'check-availability' => 'Verificar Disponibilidade',
                'checking' => 'Verificando...',
                'date-day' => 'Data',
                'delivery-slot-check' => 'Verificar Disponibilidade de Entrega',
                'enter-zipcode' => 'Digite seu CEP',
                'loading-slots' => 'Carregando faixas de entrega disponíveis...',
                'no-slots' => 'Nenhuma faixa de entrega disponível para esta área.',
                'time-slots' => 'Faixas de Horário Disponíveis',
                'title' => 'Faixas de Horário de Entrega',
                'zipcode-placeholder' => 'ex.: 123456',
            ],
        ],
    ],
];
