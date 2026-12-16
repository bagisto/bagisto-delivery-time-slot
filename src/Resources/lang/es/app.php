<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Crear',
            'delete' => 'Eliminar',
            'edit' => 'Editar',
            'index' => 'Crear',
            'manage' => 'Create & Edit',
            'settings' => 'Configuración',
            'view' => 'Ver',
        ],

        'datagrid' => [
            'action' => 'Acciones',
            'allowed-orders' => 'Pedidos permitidos',
            'billed-to' => 'Facturado a',
            'customer-name' => 'Nombre del cliente',
            'delivery-date' => 'Fecha de entrega',
            'delivery-day' => 'Día de entrega',
            'delivery-orders' => 'Pedidos de entrega',
            'delivery-time-from' => 'Hora de entrega desde',
            'delivery-time-slots' => 'Franjas horarias de entrega',
            'delivery-time-to' => 'Hora de entrega hasta',
            'end-time' => 'Hora de finalización',
            'guest' => 'Invitado',
            'order' => 'Pedido#',
            'order-id' => 'ID de pedido',
            'per-page' => 'Por página',
            'select-action' => 'Seleccionar Acción',
            'seller-name' => 'Nombre del vendedor',
            'shipped-to' => 'Enviado a',
            'start-time' => 'Hora de inicio',

            'status' => [
                'canceled' => 'Cancelado',
                'closed' => 'Cerrado',
                'completed' => 'Completado',
                'fraud' => 'Fraude',
                'pending' => 'Pendiente',
                'pending-payment' => 'Pago Pendiente',
                'processing' => 'Procesando',
                'title' => 'Estado',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Acción',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Franjas horarias de entrega del administrador',
            'back-btn' => 'Volver',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Cree franjas horarias de entrega antes de eliminarlas.',
            'create-failed' => 'No se crearon las franjas horarias de entrega. Complete todos los campos.',
            'create-success' => 'Franjas horarias de entrega creadas correctamente.',
            'date' => 'Date',
            'day' => 'Día',
            'day-saved' => 'Día de entrega guardado. Añada sus franjas horarias a continuación.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => '¿Está seguro de que desea eliminar esta franja?',
            'delete-failed' => 'No se eliminaron las franjas horarias de entrega.',
            'delete-success' => 'Franjas horarias de entrega eliminadas correctamente.',
            'delivery-date-day' => 'Fecha/Día de entrega',
            'delivery-date-error' => 'La fecha y el día no coinciden',
            'delivery-orders' => 'Pedidos de entrega',
            'delivery-slots' => 'Franjas de entrega',
            'delivery-time' => 'Hora de entrega',
            'delivery-time-slots' => 'Franjas horarias de entrega',
            'disable' => 'Deshabilitar',
            'edit' => 'Edit',
            'enable' => 'Habilitar',
            'end-time' => 'Hora de finalización',
            'end-time-exception' => '*La hora de finalización debe ser mayor que la hora de inicio',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'General',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Cupos',
            'save-btn' => 'Guardar franjas horarias',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Seleccionar fecha',
            'selected-count' => ':count selected',
            'settings' => 'Configuración',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Hora de inicio',
            'start-time-exception' => '*La hora de inicio debe ser menor que la hora de finalización',
            'status' => 'Estado',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Franjas horarias',
            'title' => 'Franja horaria de entrega',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Agregar franja horaria',
                'delete' => 'Eliminar',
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
                'slots' => 'Franjas',
            ],

            'days' => [
                'friday' => 'Viernes',
                'monday' => 'Lunes',
                'saturday' => 'Sábado',
                'sunday' => 'Domingo',
                'thursday' => 'Jueves',
                'tuesday' => 'Martes',
                'wednesday' => 'Miércoles',
            ],

            'errors' => [
                'already-created' => 'La franja horaria de entrega ya existe.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Las fechas de entrega deben proporcionarse en una lista válida.',
                'delivery-date-each' => 'Cada fecha de entrega es obligatoria.',
                'delivery-date-required' => 'Debe seleccionarse al menos una fecha de entrega.',
                'delivery-day-array' => 'Los días de entrega deben proporcionarse en una lista válida.',
                'delivery-day-each' => 'Cada día de entrega es obligatorio.',
                'delivery-day-required' => 'Debe seleccionarse al menos un día de entrega.',
                'end-time-array' => 'Las horas de finalización deben proporcionarse en una lista válida.',
                'end-time-each' => 'Proporcione una hora de finalización para cada franja de entrega.',
                'end-time-required' => 'La hora de finalización es obligatoria para cada franja.',
                'minimum-time-required' => 'Especifique el tiempo mínimo de preparación antes de la entrega.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Los cupos de entrega deben proporcionarse en una lista válida.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Cada franja debe tener un valor de cupo.',
                'quota-min' => 'El cupo debe ser al menos 1 por franja.',
                'quota-numeric' => 'Los valores de cupo deben ser solo números.',
                'quota-required' => 'El cupo de entrega es obligatorio para cada franja.',
                'start-time-array' => 'Las horas de inicio deben proporcionarse en una lista válida.',
                'start-time-each' => 'Proporcione una hora de inicio para cada franja de entrega.',
                'start-time-error' => 'La hora de inicio debe ser diferente para el mismo día de entrega.',
                'start-time-required' => 'La hora de inicio es obligatoria para cada franja.',
                'status-array' => 'Los estados deben proporcionarse en una lista válida.',
                'status-each' => 'Cada franja debe tener un estado (activo/inactivo).',
                'status-required' => 'El estado es obligatorio para cada franja.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Ingrese el número de días, ej.: 5. Y \\\\\"cero\\\\\" se considerará como el día actual',
                'minimum-time-exception' => 'El tiempo mínimo requerido debe estar entre 1 y 7',
                'save' => 'Save',
                'title' => 'Días mínimos requeridos en el procesamiento del pedido para el envío',
            ],
        ],

        'emails' => [
            'dear' => 'Estimado/a :admin_name',

            'orders' => [
                'billing-address' => 'Dirección de facturación',
                'carrier' => 'Transportista',
                'contact' => 'Contacto',
                'discount' => 'Descuento',
                'excl-tax' => 'Sin impuestos: ',
                'grand-total' => 'Total general',
                'name' => 'Nombre',
                'payment' => 'Pago',
                'price' => 'Precio',
                'qty' => 'Cantidad',
                'shipping' => 'Envío',
                'shipping-address' => 'Dirección de envío',
                'shipping-handling' => 'Manejo de envío',
                'shipping-handling-excl-tax' => 'Manejo de envío (sin impuestos)',
                'shipping-handling-incl-tax' => 'Manejo de envío (con impuestos)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (sin impuestos)',
                'subtotal-incl-tax' => 'Subtotal (con impuestos)',
                'tax' => 'Impuesto',
                'tracking-number' => 'Número de seguimiento: :tracking_number',

                'canceled' => [
                    'greeting' => 'Ha cancelado el pedido :order_id realizado el :created_at',
                    'subject' => 'Nuevo pedido cancelado',
                    'summary' => 'Resumen del pedido',
                    'title' => '¡Pedido cancelado!',
                ],

                'created' => [
                    'greeting' => 'Tiene un nuevo pedido :order_id realizado el :created_at',
                    'subject' => 'Confirmación de nuevo pedido',
                    'summary' => 'Resumen del pedido',
                    'title' => '¡Confirmación de pedido!',
                ],

                'inventory-source' => [
                    'greeting' => 'Ha enviado el pedido :order_id realizado el :created_at',
                    'subject' => 'Confirmación de nuevo envío',
                    'summary' => 'Resumen del envío',
                    'title' => '¡Pedido enviado!',
                ],

                'invoiced' => [
                    'greeting' => 'Su factura #:invoice_id para el pedido :order_id creada el :created_at',
                    'subject' => 'Confirmación de nueva factura',
                    'summary' => 'Resumen de la factura',
                    'title' => '¡Confirmación de factura!',
                ],

                'refunded' => [
                    'greeting' => 'Ha reembolsado el pedido :order_id realizado el :created_at',
                    'subject' => 'Confirmación de nuevo reembolso',
                    'summary' => 'Resumen del reembolso',
                    'title' => '¡Pedido reembolsado!',
                ],

                'shipped' => [
                    'greeting' => 'Ha enviado el pedido :order_id realizado el :created_at',
                    'subject' => 'Confirmación de nuevo envío',
                    'summary' => 'Resumen del envío',
                    'title' => '¡Pedido enviado!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Formato de hora',
            'display-total-days' => 'Mostrar días totales',
            'enable' => 'Habilitar',
            'error-message' => 'Mensaje de error',
            'minimum-time' => 'Tiempo mínimo requerido en el proceso del pedido',
            'success-message' => ':name guardado correctamente.',
            'total-days-info' => 'Ingrese el número de días, ej.: 7',

            'delivery-time-setting' => [
                'info' => 'La franja horaria de entrega permite a los clientes seleccionar su franja horaria preferida para la entrega o servicios según su disponibilidad o conveniencia.',
                'title' => 'Configuración de tiempo de entrega',
            ],

            'delivery-time-slot' => [
                'info' => 'Franja horaria de entrega.',
                'title' => 'Franja horaria de entrega',
            ],

            'setting' => [
                'info' => 'Configure los ajustes y mensajes de error para el módulo de franjas horarias de entrega.',
                'title' => 'Configuraciones',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Atrás',
            'create-success' => 'Código postal creado correctamente.',
            'delete-success' => 'Código postal eliminado correctamente.',
            'update-success' => 'Código postal actualizado correctamente.',

            'create' => [
                'save-btn' => 'Guardar código postal',
                'success' => 'Código postal creado correctamente.',
                'title' => 'Crear código postal de franja horaria de entrega',
                'zip-from' => 'Código postal desde',
                'zip-to' => 'Código postal hasta',

                'status' => [
                    'title' => 'Estado',

                    'options' => [
                        'active' => 'Activo',
                        'inactive' => 'Inactivo',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Actualizar código postal',
                'title' => 'Editar código postal',
                'update-success' => 'Código postal actualizado correctamente.',
                'zip-from' => 'Código postal desde',
                'zip-to' => 'Código postal hasta',

                'status' => [
                    'title' => 'Estado',

                    'options' => [
                        'active' => 'Activo',
                        'inactive' => 'Inactivo',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Crear nuevo',
                'title' => 'Códigos postales',

                'datagrid' => [
                    'delete' => 'Eliminar',
                    'edit' => 'Editar',
                    'id' => 'ID',
                    'zip-from' => 'Código postal desde',
                    'zip-to' => 'Código postal hasta',

                    'status' => [
                        'title' => 'Estado',

                        'options' => [
                            'active' => 'Activo',
                            'inactive' => 'Inactivo',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Número de seguimiento',

        'checkout' => [
            'admin' => 'Administrador',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Día/Fecha',
            'full' => 'Full',
            'message' => 'No hay franjas horarias disponibles.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Vendedor',
            'shipping-method-required' => 'El campo \\\\\"Método de envío\\\\\" es obligatorio.',
            'slots-left' => 'left',
            'time' => 'Hora',
            'time-slots' => 'Franjas horarias de entrega',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Fecha/Día de entrega',
                    'delivery-time' => 'Hora de entrega',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Configuración de tiempo de entrega',
            'save-btn' => 'Guardar',
            'title' => 'Franja horaria de entrega',
        ],

        'emails' => [
            'dear' => 'Estimado/a :customer_name',

            'customer' => [
                'time-slots' => 'Franjas horarias',
            ],

            'orders' => [
                'billing-address' => 'Dirección de facturación',
                'carrier' => 'Transportista',
                'contact' => 'Contacto',
                'delivery-time-slot' => 'Franja horaria de entrega',
                'delivery-time-slot-details' => ':date - de :start a :end (:day)',
                'discount' => 'Descuento',
                'excl-tax' => 'Sin impuestos: ',
                'grand-total' => 'Total general',
                'name' => 'Nombre',
                'payment' => 'Pago',
                'price' => 'Precio',
                'qty' => 'Cantidad',
                'shipping' => 'Envío',
                'shipping-address' => 'Dirección de envío',
                'shipping-handling' => 'Manejo de envío',
                'shipping-handling-excl-tax' => 'Manejo de envío (sin impuestos)',
                'shipping-handling-incl-tax' => 'Manejo de envío (con impuestos)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (sin impuestos)',
                'subtotal-incl-tax' => 'Subtotal (con impuestos)',
                'tax' => 'Impuesto',
                'tracking-number' => 'Número de seguimiento: :tracking_number',

                'canceled' => [
                    'greeting' => 'Su pedido :order_id realizado el :created_at ha sido cancelado',
                    'subject' => 'Nuevo pedido cancelado',
                    'summary' => 'Resumen del pedido',
                    'title' => '¡Pedido cancelado!',
                ],

                'commented' => [
                    'subject' => 'Nuevo comentario agregado',
                    'title' => 'Nuevo comentario agregado a su pedido :order_id realizado el :created_at',
                ],

                'created' => [
                    'greeting' => 'Gracias por su pedido :order_id realizado el :created_at',
                    'subject' => 'Confirmación de nuevo pedido',
                    'summary' => 'Resumen del pedido',
                    'title' => '¡Confirmación de pedido!',
                ],

                'invoiced' => [
                    'greeting' => 'Su factura #:invoice_id para el pedido :order_id creada el :created_at',
                    'subject' => 'Confirmación de nueva factura',
                    'summary' => 'Resumen de la factura',
                    'title' => '¡Confirmación de factura!',
                ],

                'refunded' => [
                    'greeting' => 'Se ha iniciado un reembolso para el pedido :order_id realizado el :created_at',
                    'subject' => 'Confirmación de nuevo reembolso',
                    'summary' => 'Resumen del reembolso',
                    'title' => '¡Pedido reembolsado!',
                ],

                'shipped' => [
                    'greeting' => 'Su pedido :order_id realizado el :created_at ha sido enviado',
                    'subject' => 'Confirmación de nuevo envío',
                    'summary' => 'Resumen del envío',
                    'title' => '¡Pedido enviado!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Franjas de entrega disponibles',
                'check-availability' => 'Verificar disponibilidad',
                'checking' => 'Verificando...',
                'date-day' => 'Fecha',
                'delivery-slot-check' => 'Comprobar disponibilidad de entrega',
                'enter-zipcode' => 'Ingrese su código postal',
                'loading-slots' => 'Cargando franjas horarias disponibles...',
                'no-slots' => 'No hay franjas horarias de entrega disponibles para esta área.',
                'time-slots' => 'Franjas horarias disponibles',
                'title' => 'Franjas horarias de entrega',
                'zipcode-placeholder' => 'ej. 123456',
            ],
        ],
    ],
];
