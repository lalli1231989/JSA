<?php

declare(strict_types=1);

$path = __DIR__ . '/../lang/fr.json';
if (!is_file($path)) {
    fwrite(STDERR, "fr.json not found\n");
    exit(1);
}

$raw = file_get_contents($path);
if (!is_string($raw) || trim($raw) === '') {
    fwrite(STDERR, "fr.json empty\n");
    exit(1);
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    fwrite(STDERR, "fr.json invalid json\n");
    exit(1);
}

$fixes = [
    // Domain corrections
    'البوليصة' => 'Police',
    'البواليص' => 'Polices',
    'المطالبة' => 'Sinistre',
    'المطالبات' => 'Sinistres',
    'أنواع المطالبات' => 'Types de sinistres',
    'قائمة المطالبات' => 'Liste des sinistres',
    'د.م' => 'DH',
    'دين' => 'Dette',
    'مديون' => 'En dette',
    'مؤدى' => 'Payé',
    'غير مؤدى' => 'Non payé',
    'جزئي' => 'Partiel',
    'نقدي' => 'Espèces',
    'بنكي' => 'Bancaire',
    'تحويل بنكي' => 'Virement bancaire',
    'الصندوق' => 'La caisse',
    'الصندوق النقدي' => 'La caisse',
    'البنك المغربي' => 'Banque marocaine',
    'شيكات تحت التحصيل' => 'Chèques à encaisser',
    'الصناديق' => 'Caisses',
    'حساب بنكي' => 'Compte bancaire',
    'شيك' => 'Chèque',
    'شيكات' => 'Chèques',
    'شيكات قيد التحصيل' => 'Chèques à encaisser',
    'أداء شركة' => 'Paiement compagnie',
    'أداء لشركة' => 'Paiement compagnie',
    'أداءات الشركات' => 'Paiements compagnies',
    'تسجيل الخروج' => 'Se déconnecter',
    'الملف الشخصي' => 'Profil',
    'الإعدادات' => 'Paramètres',
    'اختر الصندوق' => 'Choisir le compte',
    'الصندوق *' => 'Compte *',
    'التهيئة الافتتاحية' => 'Configuration initiale',
    'attestation auto' => 'attestation auto',

    // Missing Arabic keys
    'إجمالي الدفعات' => 'Total des paiements',
    'إجمالي الدفعات أكبر من المبلغ المتبقي.' => 'Le total des paiements dépasse le montant restant.',
    'إجمالي الدفعات يتجاوز المبلغ المتبقي للبوليصة.' => 'Le total des paiements dépasse le montant restant de la police.',
    'إجمالي الدين' => 'Montant total de la dette',
    'اختر الحساب' => 'Choisir le compte',
    'إدخال الحسابات والأرصدة الافتتاحية والديون القديمة قبل الانطلاق' => 'Saisir les comptes, soldes d’ouverture et anciennes dettes avant le démarrage',
    'إزالة' => 'Supprimer',
    'استحقاق الشيك' => 'Échéance du chèque',
    'اسم الحساب' => 'Nom du compte',
    'اسم بنك الشيك' => 'Banque du chèque',
    'إضافة الدين' => 'Ajouter la dette',
    'إضافة حساب' => 'Ajouter un compte',
    'إضافة سطر دفع' => 'Ajouter une ligne de paiement',
    'الحساب' => 'Compte',
    'الحسابات المالية' => 'Comptes financiers',
    'الرصيد المستهدف' => 'Solde cible',
    'المبلغ أكبر من المتبقي في الدين الافتتاحي.' => 'Le montant dépasse le restant de la dette d’ouverture.',
    'إلى حساب' => 'Vers le compte',
    'بنك الشيك' => 'Banque du chèque',
    'بيانات الشيك غير مكتملة.' => 'Les données du chèque sont incomplètes.',
    'بيانات الشيك غير مكتملة. رقم الشيك واسم البنك وتاريخ الاستحقاق إلزامية.' => 'Données du chèque incomplètes. Le numéro du chèque, la banque et la date d’échéance sont obligatoires.',
    'تاريخ الإثبات' => 'Date de référence',
    'تاريخ التحويل' => 'Date du transfert',
    'تحويل بين الحسابات' => 'Transfert entre comptes',
    'التحويلات' => 'Transferts',
    'تسجيل الدفعات' => 'Enregistrer les paiements',
    'تسجيل الرصيد الافتتاحي' => 'Enregistrer le solde d’ouverture',
    'تفاصيل الدفعات' => 'Détails des paiements',
    'تم تحديث الحساب المالي بنجاح.' => 'Le compte financier a été mis à jour avec succès.',
    'تم تسجيل التحويل المالي بنجاح.' => 'Le transfert financier a été enregistré avec succès.',
    'تم تسجيل الرصيد الافتتاحي للحساب.' => 'Le solde d’ouverture du compte a été enregistré avec succès.',
    'تم تسجيل دين الشركة الافتتاحي بنجاح.' => 'La dette d’ouverture de la compagnie a été enregistrée avec succès.',
    'تم تسجيل سداد الدين الافتتاحي بنجاح.' => 'Le règlement de la dette d’ouverture a été enregistré avec succès.',
    'تم حذف الحساب المالي بنجاح.' => 'Le compte financier a été supprimé avec succès.',
    'تمت إضافة الحساب المالي بنجاح.' => 'Le compte financier a été ajouté avec succès.',
    'تنفيذ التحويل' => 'Exécuter le transfert',
    'حالة الشيك' => 'Statut du chèque',
    'ديون الشركات الافتتاحية' => 'Dettes d’ouverture des compagnies',
    'رصيد الحساب المحول منه غير كافٍ.' => 'Le solde du compte source est insuffisant.',
    'رصيد الحساب غير كافٍ.' => 'Le solde du compte est insuffisant.',
    'رقم الشيك' => 'Numéro du chèque',
    'سداد' => 'Règlement',
    'سداد دفعات البوليصة' => 'Règlement des paiements de la police',
    'لا توجد تحويلات بعد' => 'Aucun transfert pour le moment',
    'لا توجد حسابات مالية بعد' => 'Aucun compte financier pour le moment',
    'لا توجد دفعات سابقة' => 'Aucun paiement précédent',
    'لا توجد ديون افتتاحية مسجلة' => 'Aucune dette d’ouverture enregistrée',
    'لا توجد سدادات افتتاحية بعد' => 'Aucun règlement d’ouverture pour le moment',
    'محصل' => 'Encaissé',
    'مرجع' => 'Référence',
    'مرجع التحويل' => 'Référence du transfert',
    'مرجع بنكي' => 'Référence bancaire',
    'مرجع/شيك' => 'Référence/Chèque',
    'مرفوض' => 'Rejeté',
    'مستلم' => 'Reçu',
    'ملاحظة' => 'Note',
    'ملاحظة عامة' => 'Note générale',
    'من' => 'De',
    'من حساب' => 'Depuis le compte',
    'مودع' => 'Déposé',
    'نوع الحساب' => 'Type de compte',
    'دفعات البوليص' => 'Paiements des polices',
    'قيود اليومية' => 'Écritures du journal',
    'سدادات الديون الافتتاحية' => 'Règlements des dettes d’ouverture',
    'تفاصيل الارتباطات' => 'Détails des liens',
    'لا يمكن حذف الحساب لوجود ارتباطات مالية مباشرة. قم بتعطيله بدلا من حذفه.' => 'Le compte ne peut pas être supprimé à cause de liens financiers directs. Désactivez-le au lieu de le supprimer.',
    'يمكن تسجيل دفعة واحدة أو عدة دفعات/شيكات في نفس العملية' => 'Il est possible d’enregistrer un seul paiement ou plusieurs paiements/chèques dans la même opération',

    // Missing auth/common english keys
    'A new verification link has been sent to the email address you provided during registration.' => 'Un nouveau lien de vérification a été envoyé à l’adresse e-mail fournie lors de l’inscription.',
    'Already registered?' => 'Déjà inscrit ?',
    'Are you sure you want to delete your account?' => 'Êtes-vous sûr de vouloir supprimer votre compte ?',
    'auth.password' => 'Le mot de passe est incorrect.',
    'Cancel' => 'Annuler',
    'Confirm' => 'Confirmer',
    'Confirm Password' => 'Confirmer le mot de passe',
    'Delete Account' => 'Supprimer le compte',
    'Email' => 'E-mail',
    'IP' => 'IP',
    'Log Out' => 'Se déconnecter',
    'Name' => 'Nom',
    'Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.' => 'Une fois votre compte supprimé, toutes ses ressources et ses données seront définitivement supprimées. Avant de supprimer votre compte, téléchargez les données ou informations que vous souhaitez conserver.',
    'Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.' => 'Une fois votre compte supprimé, toutes ses ressources et ses données seront définitivement supprimées. Saisissez votre mot de passe pour confirmer la suppression définitive de votre compte.',
    'Password' => 'Mot de passe',
    'Register' => 'S’inscrire',
    'Resend Verification Email' => 'Renvoyer l’e-mail de vérification',
    'This is a secure area of the application. Please confirm your password before continuing.' => 'Ceci est une zone sécurisée de l’application. Veuillez confirmer votre mot de passe avant de continuer.',
];

$count = 0;
foreach ($fixes as $key => $value) {
    if (!array_key_exists($key, $data) || $data[$key] !== $value) {
        $data[$key] = $value;
        $count++;
    }
}

ksort($data, SORT_STRING);

$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($json === false) {
    fwrite(STDERR, "encode failed\n");
    exit(1);
}

file_put_contents($path, $json . PHP_EOL);
echo "Updated keys: {$count}\n";
