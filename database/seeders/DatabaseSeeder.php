<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\ServiceOrderItemType;
use App\Enums\ServiceOrderStatus;
use App\Enums\StockMovementType;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Equipment;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Services\ServiceOrderService;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(StockService $stockService, ServiceOrderService $orderService): void
    {
        // 1. Usuários (Atendente e Técnico de Bancada)
        $admin = User::create([
            'name' => 'Carlos Recepção',
            'email' => 'admin@assistencia.local',
            'password' => Hash::make('12345678'),
        ]);

        $technician = User::create([
            'name' => 'Marcos Técnico',
            'email' => 'tecnico@assistencia.local',
            'password' => Hash::make('12345678'),
        ]);

        // 2. Categorias de Peças
        $catStorage = Category::create(['name' => 'Armazenamento (SSD / HD)']);
        $catMemory  = Category::create(['name' => 'Memória RAM']);
        $catPower   = Category::create(['name' => 'Fontes e Carregadores']);
        $catInputs  = Category::create(['name' => 'Insumos e Refrigeração']);

        // 3. Produtos (Criados com saldo 0 para dar entrada auditada via StockService)
        $ssd480 = Product::create([
            'category_id' => $catStorage->id,
            'sku' => 'SSD-KING-480',
            'name' => 'SSD Kingston A400 480GB SATA',
            'cost_price' => 165.00,
            'sale_price' => 280.00,
            'stock_quantity' => 0,
            'min_stock_alert' => 3,
            'location' => 'Prateleira A1',
        ]);

        $ram8gb = Product::create([
            'category_id' => $catMemory->id,
            'sku' => 'RAM-DDR4-8G-3200',
            'name' => 'Memória RAM 8GB DDR4 3200MHz Notebook',
            'cost_price' => 110.00,
            'sale_price' => 195.00,
            'stock_quantity' => 0,
            'min_stock_alert' => 2,
            'location' => 'Gaveta B2',
        ]);

        $fonteDell = Product::create([
            'category_id' => $catPower->id,
            'sku' => 'FNT-DELL-65W',
            'name' => 'Fonte Carregador Notebook Dell 19.5V 3.34A 65W',
            'cost_price' => 65.00,
            'sale_price' => 130.00,
            'stock_quantity' => 0,
            'min_stock_alert' => 2,
            'location' => 'Prateleira C1',
        ]);

        $pastaTermica = Product::create([
            'category_id' => $catInputs->id,
            'sku' => 'INS-PASTA-PRATA',
            'name' => 'Aplicação Pasta Térmica Prata Alta Condutividade',
            'cost_price' => 10.00,
            'sale_price' => 35.00,
            'stock_quantity' => 0,
            'min_stock_alert' => 5,
            'location' => 'Bancada 01',
        ]);

        // 4. Entrada inicial de estoque via StockService (gera Kardex)
        $stockService->move($ssd480, StockMovementType::ENTRY, 10, $admin->id, null, 165.00, 'Estoque inicial - NF 1042');
        $stockService->move($ram8gb, StockMovementType::ENTRY, 8, $admin->id, null, 110.00, 'Estoque inicial - NF 1042');
        $stockService->move($fonteDell, StockMovementType::ENTRY, 4, $admin->id, null, 65.00, 'Estoque inicial - NF 1045');
        $stockService->move($pastaTermica, StockMovementType::ENTRY, 15, $admin->id, null, 10.00, 'Estoque inicial insumos');

        // 5. Catálogo de Serviços (Mão de Obra)
        $srvFormatacao = Service::create([
            'name' => 'Formatação Completa + Backup + Pacote Office',
            'base_price' => 120.00,
            'estimated_minutes' => 120,
            'warranty_days' => 30,
        ]);

        $srvLimpeza = Service::create([
            'name' => 'Limpeza Preventiva Interna + Troca de Pasta Térmica',
            'base_price' => 100.00,
            'estimated_minutes' => 90,
            'warranty_days' => 90,
        ]);

        $srvTrocaPeca = Service::create([
            'name' => 'Instalação e Configuração de Hardware (SSD/RAM)',
            'base_price' => 60.00,
            'estimated_minutes' => 45,
            'warranty_days' => 90,
        ]);

        // 6. Clientes e seus Equipamentos
        $cliente1 = Customer::create([
            'name' => 'Ana Beatriz Oliveira',
            'document' => '123.456.789-00',
            'email' => 'ana.beatriz@email.com',
            'phone' => '(84) 99911-2233',
            'whatsapp' => '5584999112233',
            'city' => 'Caraúbas',
            'state' => 'RN',
        ]);

        $notebookDell = Equipment::create([
            'customer_id' => $cliente1->id,
            'type' => 'Notebook',
            'brand' => 'Dell',
            'model' => 'Inspiron 15 3520',
            'serial_number' => 'BR-DL98234X',
            'specifications' => 'Intel Core i5-1235U, 8GB RAM, HD 1TB',
        ]);

        $cliente2 = Customer::create([
            'name' => 'Escritório Contábil Silva & Sousa Ltda',
            'document' => '12.345.678/0001-99',
            'email' => 'contato@silvasousa.com.br',
            'phone' => '(84) 3337-1100',
            'whatsapp' => '5584988004455',
            'city' => 'Mossoró',
            'state' => 'RN',
        ]);

        $desktopLenovo = Equipment::create([
            'customer_id' => $cliente2->id,
            'type' => 'Desktop',
            'brand' => 'Lenovo',
            'model' => 'ThinkCentre M720s',
            'serial_number' => 'PC0X9921',
            'patrimony_code' => 'PAT-014',
            'specifications' => 'Core i7 9ª Gen, 16GB RAM, SSD 256GB',
        ]);

        // =====================================================================
        // SIMULAÇÃO 1: OS Aprovada e em Execução (Deve baixar estoque automaticamente)
        // =====================================================================
        $os1 = $orderService->createOrder([
            'customer_id' => $cliente1->id,
            'equipment_id' => $notebookDell->id,
            'technician_id' => $technician->id,
            'reported_defect' => 'Notebook extremamente lento para iniciar e abrir programas.',
            'device_password' => '1234',
            'accessories_included' => 'Carregador original Dell',
            'physical_condition' => 'Carcaça íntegra, leves marcas de uso na tampa.',
            'estimated_completion_date' => now()->addDays(2)->toDateString(),
        ], $admin->id);

        // Adiciona SSD + Instalação + Formatação
        $orderService->addItem($os1, ServiceOrderItemType::PRODUCT, $ssd480->id, 1, null, $technician->id);
        $orderService->addItem($os1, ServiceOrderItemType::SERVICE, $srvTrocaPeca->id, 1, null, $technician->id);
        $orderService->addItem($os1, ServiceOrderItemType::SERVICE, $srvFormatacao->id, 1, null, $technician->id);

        // Cliente aprova o orçamento -> StockService deve baixar 1 SSD (saldo cai de 10 para 9)
        $orderService->changeStatus($os1, ServiceOrderStatus::APPROVED, $admin->id, 'Cliente aprovou via WhatsApp.');
        $orderService->changeStatus($os1, ServiceOrderStatus::IN_PROGRESS, $technician->id, 'Clonagem e instalação do sistema iniciadas.');

        // =====================================================================
        // SIMULAÇÃO 2: OS Concluída, Entregue e Faturada no PIX
        // =====================================================================
        $os2 = $orderService->createOrder([
            'customer_id' => $cliente2->id,
            'equipment_id' => $desktopLenovo->id,
            'technician_id' => $technician->id,
            'reported_defect' => 'Desligando sozinho após 15 minutos de uso por superaquecimento.',
            'accessories_included' => 'Apenas gabinete',
            'physical_condition' => 'Sem parafusos na tampa lateral esquerda.',
        ], $admin->id);

        $orderService->addItem($os2, ServiceOrderItemType::SERVICE, $srvLimpeza->id, 1, null, $technician->id);
        $orderService->addItem($os2, ServiceOrderItemType::PRODUCT, $pastaTermica->id, 1, null, $technician->id);

        $orderService->changeStatus($os2, ServiceOrderStatus::APPROVED, $admin->id, 'Aprovado pelo setor de TI.');
        $orderService->deliverAndBill($os2, PaymentMethod::PIX, true, null, $admin->id);
    }
}