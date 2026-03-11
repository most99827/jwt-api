<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'يجب قبول حقل :attribute.',
    'accepted_if' => 'يجب قبول حقل :attribute عندما يكون :other هو :value.',
    'active_url' => 'يجب أن يكون حقل :attribute عنوان URL صالحًا.',
    'after' => 'يجب أن يكون حقل :attribute تاريخًا بعد :date.',
    'after_or_equal' => 'يجب أن يكون حقل :attribute تاريخًا بعد أو يساوي :date.',
    'alpha' => 'يجب أن يحتوي حقل :attribute على أحرف فقط.',
    'alpha_dash' => 'يجب أن يحتوي حقل :attribute على أحرف وأرقام وشرطات وشرطات سفلية فقط.',
    'alpha_num' => 'يجب أن يحتوي حقل :attribute على أحرف وأرقام فقط.',
    'array' => 'يجب أن يكون حقل :attribute مصفوفة.',
    'ascii' => 'يجب أن يحتوي حقل :attribute على أحرف ورموز أبجدية رقمية أحادية البايت فقط.',
    'before' => 'يجب أن يكون حقل :attribute تاريخًا قبل :date.',
    'before_or_equal' => 'يجب أن يكون حقل :attribute تاريخًا قبل أو يساوي :date.',
    'between' => [
        'array' => 'يجب أن يحتوي حقل :attribute على ما بين :min و :max من العناصر.',
        'file' => 'يجب أن يكون حقل :attribute بين :min و :max كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute بين :min و :max.',
        'string' => 'يجب أن يكون حقل :attribute بين :min و :max من الأحرف.',
    ],
    'boolean' => 'يجب أن يكون حقل :attribute صحيحًا أو خطأ.',
    'can' => 'يحتوي حقل :attribute على قيمة غير مصرح بها.',
    'confirmed' => 'تأكيد حقل :attribute غير متطابق.',
    'contains' => 'يفتقد حقل :attribute إلى قيمة مطلوبة.',
    'current_password' => 'كلمة المرور غير صحيحة.',
    'date' => 'حقل :attribute ليس تاريخًا صالحًا.',
    'date_equals' => 'يجب أن يكون حقل :attribute تاريخًا مساويًا لـ :date.',
    'date_format' => 'حقل :attribute لا يتوافق مع التنسيق :format.',
    'decimal' => 'يجب أن يحتوي حقل :attribute على :decimal من الخانات العشرية.',
    'declined' => 'يجب رفض حقل :attribute.',
    'declined_if' => 'يجب رفض حقل :attribute عندما يكون :other هو :value.',
    'different' => 'يجب أن يكون حقل :attribute مختلفًا عن :other.',
    'digits' => 'يجب أن يتكون حقل :attribute من :digits أرقام.',
    'digits_between' => 'يجب أن يكون حقل :attribute بين :min و :max من الأرقام.',
    'dimensions' => 'أبعاد الصورة في حقل :attribute غير صالحة.',
    'distinct' => 'حقل :attribute يحتوي على قيمة مكررة.',
    'doesnt_end_with' => 'يجب ألا ينتهي حقل :attribute بأحد القيم التالية: :values.',
    'doesnt_start_with' => 'يجب ألا يبدأ حقل :attribute بأحد القيم التالية: :values.',
    'email' => 'يجب أن يكون حقل :attribute عنوان بريد إلكتروني صالحًا.',
    'ends_with' => 'يجب أن ينتهي حقل :attribute بأحد القيم التالية: :values.',
    'enum' => 'قيمة :attribute المختارة غير صالحة.',
    'exists' => 'حقل :attribute المختار غير صالح.',
    'extensions' => 'يجب أن يكون لملف :attribute أحد الامتدادات التالية: :values.',
    'file' => 'يجب أن يكون حقل :attribute ملفًا.',
    'filled' => 'يجب أن يحتوي حقل :attribute على قيمة.',
    'gt' => [
        'array' => 'يجب أن يحتوي حقل :attribute على أكثر من :value من العناصر.',
        'file' => 'يجب أن يكون حجم ملف :attribute أكبر من :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة :attribute أكبر من :value.',
        'string' => 'يجب أن يكون طول نص :attribute أكبر من :value من الأحرف.',
    ],
    'gte' => [
        'array' => 'يجب أن يحتوي حقل :attribute على :value من العناصر أو أكثر.',
        'file' => 'يجب أن يكون حجم ملف :attribute أكبر من أو يساوي :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة :attribute أكبر من أو تساوي :value.',
        'string' => 'يجب أن يكون طول نص :attribute أكبر من أو يساوي :value من الأحرف.',
    ],
    'hex_color' => 'يجب أن يكون حقل :attribute لونًا سداسي عشريًا صالحًا.',
    'image' => 'يجب أن يكون حقل :attribute صورة.',
    'in' => 'حقل :attribute المختار غير صالح.',
    'in_array' => 'حقل :attribute غير موجود في :other.',
    'integer' => 'يجب أن يكون حقل :attribute عددًا صحيحًا.',
    'ip' => 'يجب أن يكون حقل :attribute عنوان IP صالحًا.',
    'ipv4' => 'يجب أن يكون حقل :attribute عنوان IPv4 صالحًا.',
    'ipv6' => 'يجب أن يكون حقل :attribute عنوان IPv6 صالحًا.',
    'json' => 'يجب أن يكون حقل :attribute نصًا من نوع JSON صالحًا.',
    'list' => 'يجب أن يكون حقل :attribute قائمة.',
    'lowercase' => 'يجب أن يكون حقل :attribute مكتوبًا بأحرف صغيرة.',
    'lt' => [
        'array' => 'يجب أن يحتوي حقل :attribute على أقل من :value من العناصر.',
        'file' => 'يجب أن يكون حجم ملف :attribute أقل من :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة :attribute أقل من :value.',
        'string' => 'يجب أن يكون طول نص :attribute أقل من :value من الأحرف.',
    ],
    'lte' => [
        'array' => 'يجب ألا يحتوي حقل :attribute على أكثر من :value من العناصر.',
        'file' => 'يجب أن يكون حجم ملف :attribute أقل من أو يساوي :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة :attribute أقل من أو تساوي :value.',
        'string' => 'يجب أن يكون طول نص :attribute أقل من أو يساوي :value من الأحرف.',
    ],
    'mac_address' => 'يجب أن يكون حقل :attribute عنوان MAC صالح.',
    'max' => [
        'array' => 'يجب ألا يحتوي حقل :attribute على أكثر من :max من العناصر.',
        'file' => 'يجب ألا يكون حجم ملف :attribute أكبر من :max كيلوبايت.',
        'numeric' => 'يجب ألا تكون قيمة :attribute أكبر من :max.',
        'string' => 'يجب ألا يكون طول نص :attribute أكبر من :max من الأحرف.',
    ],
    'min' => [
        'array' => 'يجب أن يحتوي حقل :attribute على الأقل على :min من العناصر.',
        'file' => 'يجب أن يكون حجم ملف :attribute على الأقل :min كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة :attribute على الأقل :min.',
        'string' => 'يجب أن يكون طول نص :attribute على الأقل :min من الأحرف.',
    ],
    'min_digits' => 'يجب أن يحتوي حقل :attribute على الأقل على :min من الأرقام.',
    'missing' => 'يجب أن يكون حقل :attribute مفقودًا.',
    'missing_if' => 'يجب أن يكون حقل :attribute مفقودًا عندما يكون :other هو :value.',
    'missing_unless' => 'يجب أن يكون حقل :attribute مفقودًا ما لم يكن :other هو :value.',
    'missing_with' => 'يجب أن يكون حقل :attribute مفقودًا عندما يكون :values ​​موجودًا.',
    'missing_with_all' => 'يجب أن يكون حقل :attribute مفقودًا عندما تكون :values ​​موجودة.',
    'multiple_of' => 'يجب أن يكون حقل :attribute مضاعفًا لـ :value.',
    'not_in' => 'السمة المحددة غير صالحة.',
    'not_regex' => 'تنسيق حقل :attribute هو غير صالح.',
    'numeric' => 'يجب أن يكون حقل :attribute رقمًا.',
    'password' => [
        'letters' => 'يجب أن يحتوي حقل :attribute على حرف واحد على الأقل.',
        'mixed' => 'يجب أن يحتوي حقل :attribute على حرف كبير واحد وحرف صغير واحد على الأقل.',
        'numbers' => 'يجب أن يحتوي حقل :attribute على رقم واحد على الأقل.',
        'symbols' => 'يجب أن يحتوي حقل :attribute على رمز واحد على الأقل.',
        'uncompromised' => 'ظهرت :attribute المحددة في تسريب بيانات. يرجى اختيار سمة مختلفة.',
    ],
    'present' => 'يجب أن يكون حقل :attribute موجودًا.',
    'present_if' => 'يجب أن يكون حقل :attribute موجودًا عندما يكون :other هو :value.',
    'present_unless' => 'يجب أن يكون حقل :attribute موجودًا ما لم يكن :other هو :value.',
    'present_with' => 'يجب أن يكون حقل :attribute موجودًا عندما يكون :values ​​موجودًا.',
    'present_with_all' => 'يجب أن يكون حقل :attribute موجودًا عندما تكون :values ​​موجودة.',
    'prohibited' => 'حقل :attribute محظور.',
    'prohibited_if' => 'حقل :attribute محظور عندما يكون :other هو :value.',
    'prohibited_unless' => 'حقل :attribute محظور ما لم يكن :other في :values.',
    'prohibits' => 'يمنع حقل :attribute وجود :other.',
    'regex' => 'تنسيق حقل :attribute غير صالح.',
    'required' => 'حقل :attribute مطلوب.',
    'required_array_keys' => 'يجب أن يحتوي حقل :attribute على إدخالات لـ: :values.',
    'required_if' => 'حقل :attribute مطلوب عندما يكون :other هو :value.',
    'required_if_accepted' => 'حقل :attribute مطلوب عندما يتم قبول :other.',
    'required_if_declined' => 'حقل :attribute مطلوب عندما يتم رفض :other.',
    'required_unless' => 'حقل :attribute مطلوب ما لم يكن :other في :values.',
    'required_with' => 'حقل :attribute مطلوب عندما يكون :values ​​موجودًا.',
    'required_with_all' => 'حقل :attribute الحقل مطلوب عندما تكون :values ​​موجودة.',
    'required_without' => 'الحقل :attribute مطلوب عندما لا تكون :values ​​موجودة.',
    'required_without_all' => 'الحقل :attribute مطلوب عندما لا تكون أي من :values ​​موجودة.',
    'same' => 'يجب أن يتطابق الحقل :attribute مع :other.',
    'size' => [
        'array' => 'حقل :attribute يجب أن يحتوي على عناصر :size.',
        'file' => 'حقل :attribute يجب أن يكون :size كيلوبايت.',
        'numeric' => 'حقل :attribute يجب أن يكون :size.',
        'string' => 'حقل :attribute يجب أن يكون :size أحرف.',
    ],
    'starts_with' => 'يجب أن يبدأ حقل :attribute بأحد القيم التالية: :values.',
    'string' => 'يجب أن يكون حقل :attribute سلسلة نصية.',
    'timezone' => 'يجب أن يكون حقل :attribute منطقة زمنية صالحة.',
    'unique' => 'تم أخذ :attribute بالفعل.',
    'uploaded' => 'فشل تحميل :attribute.',
    'uppercase' => 'يجب أن يكون حقل :attribute بأحرف كبيرة.',
    'url' => 'يجب أن يكون حقل :attribute عنوان URL صالح.',
    'ulid' => 'يجب أن يكون حقل :attribute معرف ULID صالح.',
    'uuid' => 'يجب أن يكون حقل :attribute معرف UUID صالح.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'name' => 'الاسم',
        'phone' => 'رقم الهاتف',
        'address' => 'العنوان',
        'city' => 'المدينة',
        'country' => 'الدولة',
        'zip' => 'الرمز البريدي',
        'card_number' => 'رقم البطاقة',
        'card_expiry' => 'تاريخ انتهاء البطاقة',
        'card_cvv' => 'رمز التحقق',

        'site_id'                               => 'الموقع',
        'customer_id'                           => 'العميل',
        'currency_code'                         => 'كود العملة',
        'total_amount'                          => 'إجمالي المبلغ',
        'transaction_ids'                       => 'المعاملات',
        'transaction_ids.*'                     => 'رقم المعاملة',
        'trx_numbers.*'                         => 'رقم الفاتورة',
        'remain_amounts.*'                      => 'المبلغ المتبقي',
        'due_date'                              => 'تاريخ الاستحقاق',
        'due_date.*'                            => 'تاريخ الاستحقاق',
        'methods'                               => 'طرق الدفع',
        'methods.*.amount'                      => 'المبلغ',
        'methods.*.reference_number'            => 'رقم المرجع',
        'methods.*.charge'                      => 'الرسوم/المصاريف',
        'methods.*.method_id'                   => 'نوع طريقة الدفع',

        'is_unload'                             => 'إنزال البضاعة',
        'is_loaded'                             => 'تحميل البضاعة',
        'products'                              => 'المنتجات',
        'products.*.product_id'                 => 'المنتج',
        'products.*.primary_uom_id'             => 'الوحدة الأساسية',
        'products.*.primary_qty'                => 'الكمية الأساسية',
        'products.*.secondary_uom_id'           => 'الوحدة الثانوية',
        'products.*.secondary_qty'              => 'الكمية الثانوية',
        'products.*.piece_is_primary'           => 'القطعة الأساسية',
        'products.*.reason'                     => 'السبب',
        'source_code'                           => 'كود المصدر',
        'van'                                   => 'العربة',
        'van_id'                                => 'العربة',

        'items.*.product_id'                    => 'المنتج',
        'order_value'                           => 'قيمة الطلب',
        'items.*.ordered_quantity'              => 'الكمية المطلوبة',
        'items.*.ordered_quantity_by_secondary' => 'الكمية الثانوية',
        'items.*.unit_price'                    => 'سعر الوحدة',
        'items.*.sales_price'                   => 'سعر البيع',
        'items.*.price_list_id'                 => 'رقم قائمة الأسعار',
        'items.*.transaction_line_id'           => 'رقم سطر المعاملة',
        'items.*.transaction_id'                => 'رقم المعاملة',
        'items.*.product_name'                  => 'اسم المنتج',
        'items.*.reason'                        => 'سبب المرتجع',
        'items'                                 => 'الأصناف',
        'items.*.uom_id'                        => 'الوحدة',
        'items.*.secondary_uom_id'              => 'الوحدة الثانوية',

        'is_planned'                            => 'زيارة مخططة',
        'route_id'                              => 'المسار',
        'visit_id'                              => 'الزيارة',
        'activity_code'                         => 'كود النشاط',

        'invoice_type'                                  => 'نوع الفاتورة',
        'price_list_id'                                 => 'قائمة الأسعار',
        'order_items'                                   => 'أصناف الطلب',
        'order_items.*.ordered_quantity'                => 'الكمية المطلوبة',
        'order_items.*.ordered_quantity_by_secondary'   => 'الكمية الثانوية',
        'order_items.*.unit_price'                      => 'سعر الوحدة',
        'order_items.*.sales_price'                     => 'سعر البيع',
        'order_items.*.product_name'                    => 'اسم المنتج',
        'order_items.product_id'                        => 'المنتج',

        'salesperson_lat' => 'موقع المندوب',
        'salesperson_lon' => 'موقع المندوب',
        'status'                                => 'الحالة',
        'note'                                  => 'ملاحظة',
        'password_confirmation'                 => 'تأكيد كلمة المرور',
        'code'                                  => 'الرمز',
        'items.*.warehouse_id'                  => 'المستودع',
        'items.*.quantity'                      => 'الكمية',
        'amount'                                => 'المبلغ',
    ],

];
