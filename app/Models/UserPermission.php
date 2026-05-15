<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'can_view_dashboard',
        'can_view_clients',
        'can_view_policies',
        'can_view_claims',
        'can_create_claim',
        'can_edit_claim',
        'can_delete_claim',
        'can_view_company_payments',
        'can_manage_company_payments',
        'can_view_reports',
        'can_view_production_log',
        'can_create_policy',
        'can_edit_policy',
        'can_delete_policy',
        'can_renew_policy',
        'can_export_policy',
        'can_print_policy',
        'can_create_client',
        'can_edit_client',
        'can_delete_client',
        'production_log_scope',
        'policies_scope',
        'clients_scope',
        'hidden_columns',
        'can_view_sinisters_log',
        'can_create_sinister',
        'can_edit_sinister',
        'can_delete_sinister',
        'can_view_company_payments_log',
        'can_create_company_payment',
        'can_edit_company_payment',
        'can_delete_company_payment',
        'can_view_cancellations_log',
    ];

    protected $casts = [
        'hidden_columns' => 'array',
        'can_view_dashboard' => 'boolean',
        'can_view_clients' => 'boolean',
        'can_view_policies' => 'boolean',
        'can_view_claims' => 'boolean',
        'can_create_claim' => 'boolean',
        'can_edit_claim' => 'boolean',
        'can_delete_claim' => 'boolean',
        'can_view_company_payments' => 'boolean',
        'can_manage_company_payments' => 'boolean',
        'can_view_reports' => 'boolean',
        'can_view_production_log' => 'boolean',
        'can_create_policy' => 'boolean',
        'can_edit_policy' => 'boolean',
        'can_delete_policy' => 'boolean',
        'can_renew_policy' => 'boolean',
        'can_export_policy' => 'boolean',
        'can_print_policy' => 'boolean',
        'can_create_client' => 'boolean',
        'can_edit_client' => 'boolean',
        'can_delete_client' => 'boolean',
        'can_view_sinisters_log' => 'boolean',
        'can_create_sinister' => 'boolean',
        'can_edit_sinister' => 'boolean',
        'can_delete_sinister' => 'boolean',
        'can_view_company_payments_log' => 'boolean',
        'can_create_company_payment' => 'boolean',
        'can_edit_company_payment' => 'boolean',
        'can_delete_company_payment' => 'boolean',
        'can_view_cancellations_log' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
