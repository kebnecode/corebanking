<?php

namespace CoreBank\Reporting\Controllers;

use CoreBank\Reporting\Http\JsonResponse;

class ReportingController
{
    public function statementForCustomer(int $customerId): void
    {
        // Stub: in production, aggregate data from account + transaction services or a reporting DB.
        (new JsonResponse([
            'customer_id' => $customerId,
            'statement' => [],
            'message' => 'Integrate with Transaction/Account services for real statements.',
        ]))->send();
    }

    public function summary(): void
    {
        // Stub: would compute KPIs (total deposits, loans, etc.).
        (new JsonResponse([
            'kpis' => [],
            'message' => 'Add real analytics based on data warehouse or service APIs.',
        ]))->send();
    }
}

