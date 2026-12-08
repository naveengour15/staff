

@php
    $flTotal = $clients->sum(function ($client) {
        return (float) ($client->fl_balance ?? 0);
    });

    $antiTotal = $clients->sum(function ($client) {
        return (float) ($client->antitheft_balance ?? 0);
    });

    $appleTotal = $clients->sum(function ($client) {
        return (float) ($client->apple_balance ?? 0);
    });

    $flPlusTotal = $clients->sum(function ($client) {
        return (float) ($client->fl_plus_balance ?? 0);
    });
@endphp

  <div class="topbar">
        <!-- Mobile Hamburger -->
        <button class="btn btn-icon menu-toggle" onclick="openSidebar()">
            ☰
        </button>
  
        <span class="topbar-title" id="topbar-title"> Channel Balance</span>
        <div class="topbar-actions">
        <a href="{{ route('superadmin.fsr.clients.index') }}"
                class="btn btn-outline">
                    ← Back
                </a>
        </div>
    </div>  

    {{-- ===================== CLIENT LIST ===================== --}}
    <div class="card">
      
        <div class="card-body p-0">
             
            <table class="table table-bordered table-striped mb-0">
                 <thead class="table-primary">
                    <tr>
                        <th>Total</th>
                          <th>FL Balance</th>
                        <th>Anti Theft Total</th>
                        <th>Apple Total</th>
                        <th>FL Plus Total</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td></td>
                        <td><strong>{{ number_format($flTotal,2) }}</strong></td>
                        <td><strong>{{ number_format($antiTotal,2) }}</strong></td>
                        <td><strong>{{ number_format($appleTotal,2) }}</strong></td>
                        <td><strong>{{ number_format($flPlusTotal,2) }}</strong></td>
                    </tr>
                </tbody>
                <thead class="table-dark">
                    <tr>
                       
                        <th>Full Name</th>
                        <th>FL Balance</th>
                        <th>Anti Theft</th>
                        <th>Apple</th>
                        <th>FL Plus</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($clients as $client)

                    <tr>
                        <td>{{ $client->fullname }}</td>

                        <td>
                            {{ number_format((float)($client->fl_balance ?? 0),2) }}
                        </td>

                        <td>
                            {{ number_format((float)($client->antitheft_balance ?? 0),2) }}
                        </td>

                        <td>
                            {{ number_format((float)($client->apple_balance ?? 0),2) }}
                        </td>

                        <td>
                            {{ number_format((float)($client->fl_plus_balance ?? 0),2) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No Clients Found
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

