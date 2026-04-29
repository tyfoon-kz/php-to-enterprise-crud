<?php
namespace App\Filament\Resources;
use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
class ProductResource extends Resource { protected static ?string $model = Product::class; public static function form(Schema $schema): Schema { return $schema->components([Section::make('Main')->schema([TextInput::make('sku')->required()->unique(ignoreRecord: true), TextInput::make('name')->required(), Toggle::make('is_active')->default(true)]), Section::make('Classification')->schema([Select::make('category_id')->relationship('category','name')->required(), Select::make('unit_id')->relationship('unit','name')->required(), Select::make('supplier_id')->relationship('supplier','name')]), Section::make('Commercial')->schema([TextInput::make('price')->numeric()->required()->minValue(0), TextInput::make('stock')->integer()->required()->minValue(0)])]); } }

// Table reference: searchable SKU/name, category filter, active filter, edit action, confirmed delete, no bulk delete.
