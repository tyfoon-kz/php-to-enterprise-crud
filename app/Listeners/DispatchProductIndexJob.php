<?php
namespace App\Listeners;
use App\Events\ProductSaved;
use App\Jobs\RecalculateProductSearchIndex;
class DispatchProductIndexJob { public function handle(ProductSaved $event): void { RecalculateProductSearchIndex::dispatch($event->productId); } }
