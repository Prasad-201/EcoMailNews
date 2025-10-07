@if($stockPriceForFront)
<div class="dollar-rate">
    <div class="top-data">
    <table class="table table-borderless">
        <tbody>
            <tr>
              <td>
                  @include('front.sections.stock-price-card', ['stock' => $stockPriceForFront->sensex ?? null, 'name' => 'Sensex'])
              </td>
              <td>
                  @include('front.sections.stock-price-card', ['stock' => $stockPriceForFront->nifty ?? null, 'name' => 'Nifty'])
              </td>
              <td>
                  @include('front.sections.stock-price-card', ['stock' => $stockPriceForFront->nasdaq ?? null, 'name' => 'Nasdaq'])
              </td>
              <td>
                  @include('front.sections.stock-price-card', ['stock' => $stockPriceForFront->usdToInr ?? null, 'name' => 'Dollar'])
              </td>
            </tr>
        </tbody>
    </table>
    </div>
</div>
@endif
