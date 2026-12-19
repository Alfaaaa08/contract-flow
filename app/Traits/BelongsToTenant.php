<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Scopes a model to the current tenant.
 *
 * The scope fails closed: when no tenant is initialized, queries return no
 * rows instead of every tenant's rows. Code that really needs cross-tenant
 * access (for example a central admin report) must opt out explicitly with
 * withoutGlobalScope('tenant').
 */
trait BelongsToTenant {
	protected static function bootBelongsToTenant() {
		static::addGlobalScope('tenant', function (Builder $builder) {
			if (! tenancy()->initialized) {
				$builder->whereRaw('1 = 0');

				return;
			}

			$builder->where('tenant_id', tenancy()->tenant->id);
		});

		static::creating(function ($model) {
			if (tenancy()->initialized && empty($model->tenant_id)) {
				$model->tenant_id = tenancy()->tenant->id;
			}
		});
	}
}
