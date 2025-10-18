{* ASMP Shop items *}

{$oShop = $controller->getEntity()}
{$group = $controller->group}
{$aPath = $controller->getPath()}

{$filterGet = $filterGet|default:''}
{$filterPath = $filterPath|default:$aPath['path']}

{* Show shop items *}
{function name=showItems}
	{foreach $aShop_Items as $oShop_Item}
		{$shop_item_id = $oShop_Item->id}

		{$aPrices = $oShop_Item->getPrices()}

		{$item_href = $oShop_Item->getItemHref()|escape}
		{$image_small = "{$item_href}{$oShop_Item->image_small|escape}"}
		{$url = "{$oShop_Item->Shop->Structure->getPath()|escape}{$oShop_Item->getPath()|escape}"}

		<div class="col-6 col-sm-4 shop_item" data-itemid="{$shop_item_id}">
			<div class="shop_item-wrap">
				<div>
					<div class="shop_item-img">
						{$aModifications = array()}
						{$aCurrentModIDs = $controller->getCurrentModIDs($shop_item_id)}

						{if is_array($aCurrentModIDs) && count($aCurrentModIDs)}
							{$aModifications = $oShop_Item->Modifications->getAllById($aCurrentModIDs, TRUE, 'IN')}
						{/if}

						{if $filterIsUsed && isset($aModifications[0])}
							{$image_small = "{$aModifications[0]->getItemHref()|escape}{$aModifications[0]->image_small|escape}"}
						{/if}

						<img class="img-lazy" src="/templates/asmp/i/bg.svg" data-src="{$image_small}" onclick="location='{$url}'" alt="{$oShop_Item->name|escape}"/>
					</div>
					<div class="shop_item-img-addit">
						
						<div class="img_addit-wrap">
							<div class="img_addit active">
								<img class="img-lazy" src="/templates/asmp/i/bg.svg" data-src="{$image_small}" alt="{$oShop_Item->name|escape}"/>
							</div>
						</div>

						{$oPropImageDop = Core_Entity::factory('Property', 156)}
						{$aPropImageDopValues = $oPropImageDop->getValues($shop_item_id)}
						{$i = 0}

						{foreach $aPropImageDopValues as $oPropImageDopValue}
							{if $i >= 2}
								{break}
							{/if}
							{if $oPropImageDopValue->file_small}

								{$file_small = "{$item_href}{$oPropImageDopValue->file_small|escape}"}

								<div class="img_addit-wrap">
									<div class="img_addit">
										<img class="img-lazy" src="/templates/asmp/i/bg.svg" data-src="{$file_small}"/>
									</div>
								</div>
								{$i = $i + 1}
							{/if}
						{/foreach}
					</div>
				</div>
				<div class="shop_item-wrap-last">
					<div class="shop_item-name" title="{$oShop_Item->name|escape}">
						<a href="{$url}" title="{$oShop_Item->name|escape}">{$oShop_Item->name|escape}</a>
					</div>
					<div class="d-flex">
						{if $oShop_Item->marking !=''}
							<div class="shop_item-marking">Арт: {$oShop_Item->marking }</div>
						{/if}
					</div>
					<div class="shop_item-price">
						<span>
							{number_format($aPrices['price_discount'], 0, '.', ' ')} 
							<span class="shop_item-currency">{$oShop_Item->Shop_Currency->sign}</span>
						</span>
					</div>
				</div>
			</div>
		</div>

	{/foreach}
{/function}

{function name=showPagination limit=0 page=0 pre_count_page=0 post_count_page=0 i=0 items_count=0 visible_pages=0}
	{$n = ceil($items_count / $limit)}

	{if $page + 1 == $n}
		{$start_page = $page - $visible_pages + 1}
	{elseif $page - $pre_count_page > 0}
		{$start_page = $page - $pre_count_page}
	{else}
		{$start_page = 0}
	{/if}

	{if $i == $start_page && $page != 0}
		<li class="page-item page_prev">
			{$prev_number_link = ($page > 1) ? "page-{$i}/" : ""}

			<a class="page-link" href="{$filterPath}{$prev_number_link}{$aPath['tag_path']}{$filterGet}"><svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7.778 12.728" fill="currentColor" transform="scale(-1, 1)"><path d="M1.414 12.728L0 11.314 6.364 4.95l1.414 1.414z" /><path d="M6.364 7.778L0 1.414 1.414 0l6.364 6.364z" /></svg> <span>Предыдущая</span></a>
			</li>
	{/if}

	{if $i == ($page + $post_count_page + 1) && $n != ($page+1)}
		<li class="page-item page_next">
			<a class="page-link" href="{$filterPath}page-{$page+2}/{$aPath['tag_path']}{$filterGet}"><span>Следующая</span> <svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7.778 12.728" fill="currentColor"><path d="M1.414 12.728L0 11.314 6.364 4.95l1.414 1.414z" /><path d="M6.364 7.778L0 1.414 1.414 0l6.364 6.364z" /></svg></a>
		</li>
	{/if}

	{if $items_count > $limit && ($page + $post_count_page + 1) > $i}
		{* Store in the variable $group ID of the current group *}

		{* Set $link variable *}
		{$number_link = ($i != 0) ? "page-{$i + 1}/": ""}

		{if ($page - $pre_count_page) > 0 && $i == $start_page}
			<li class="page-item">
				<a href="{$filterPath}{$aPath['tag_path']}{$filterGet}" class="page-link">1</a>
			</li>
			<li class="page-item page_between disabled">
				<span class="page-link">...</span>
			</li>
		{/if}

		{* Pagination item *}
		{if $i != $page}
			{if ($page - $pre_count_page) <= $i && $i < $n}
				{* Pagination item *}
				<a href="{$filterPath}{$number_link}{$aPath['tag_path']}{$filterGet}" class="page-link">{$i + 1}</a>
			{/if}

			{if $i + 1 >= ($page + $post_count_page + 1) && $n > ($page + 1 + $post_count_page)}
				<li class="page-item page_between disabled">
					<span class="page-link">...</span>
				</li>
				<li class="page-item">
					<a href="{$filterPath}page-{$n}/{$aPath['tag_path']}{$filterGet}" class="page-link">{$n}</a>
				</li>
			{/if}
		{/if}

		{* Current pagination item *}
		{if $i == $page}
			<li class="page-item active">
				<span class="page-link">{$i+1}</span>
			</li>
		{/if}

		{* Recursive Function *}
		{showPagination limit=$limit page=$page pre_count_page=$pre_count_page post_count_page=$post_count_page i=$i+1 items_count=$items_count visible_pages=$visible_pages}
	{/if}
{/function}

{if count($aShop_Items)}
	<form method="get" action="{$aPath['path']}{$aPath['tag_path']}" data-asmpfilter="main"{if $ajaxShopItem|default:0} data-ajaxhtml="true"{/if}>

		{$switch = $switch|default:'grid'}
		{$sorting = $sorting|default:''}

		<div data-freplace="after" class="row align-items-center justify-content-end mb-4 row_sorting">
			<div class="col-auto">
				Сортировать по:
			</div>
			<div class="col-auto px-0">
				<div class="dropdown dropdown_sorting">
					<button class="btn btn-link dropdown-toggle" type="button" data-toggle="dropdown">
						{if $sorting == 1}
							цене (сначала дешевые)
						{elseif $sorting == 2}
							цене (сначала дорогие)
						{elseif $sorting == 3}
							названию А-Я
						{elseif $sorting == 4}
							названию Я-А
						{else}
							умолчанию
						{/if}
					</button>
					<div class="dropdown-menu dropdown-menu-right">
						<a class="dropdown-item{if $sorting == 1} active{/if}" data-href="sorting" href="#" data-value="1">
							цене (сначала дешевые)
						</a>
						<a class="dropdown-item{if $sorting == 2} active{/if}" data-href="sorting" href="#" data-value="2">
							цене (сначала дорогие)
						</a>
						<a class="dropdown-item{if $sorting == 3} active{/if}" data-href="sorting" href="#" data-value="3">
							названию А-Я
						</a>
						<a class="dropdown-item{if $sorting == 4} active{/if}" data-href="sorting" href="#" data-value="4">
							названию Я-А
						</a>
					</div>
				</div>
			</div>
			<div class="col-auto switch_block">
				<button type="button" class="btn btn_grid{if $switch != 'list'} active{/if}" onclick="$.switchBlock('grid')">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="#949FAF"><path d="M0 0h6v6H0zM10 0h6v6h-6zM0 10h6v6H0zM10 10h6v6h-6z" class="a"/></svg>
				</button>
				<button type="button" class="btn btn_list{if $switch == 'list'} active{/if}" onclick="$.switchBlock('list')">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 512 512" fill="#949FAF"><path d="M496 288H304a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0 128H304a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-256H304a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-128H304a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16z" opacity=".4"></path><path d="M208 288H16a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0 128H16a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-384H16A16 16 0 0 0 0 48v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16zm0 128H16a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h192a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16z"></path></svg>
				</button>
			</div>
			<input type="hidden" name="sorting" value="{$sorting|default:''}" data-filterchange=""/>
		</div>

		<div class="row row_items{if $switch == 'list'} row_list{/if}">
			{showItems}
		</div>

		{* Pagination *}
		{if $controller->total > 0 and $controller->limit > 0 and ceil($controller->total / $controller->limit) > 1}
			{$count_pages = ceil($controller->total / $controller->limit)}

			{$visible_pages = 5}

			{$real_visible_pages = ($count_pages < $visible_pages) ? $count_pages : $visible_pages}

			{* Links before current *}
			{if $controller->page - (floor($real_visible_pages / 2)) < 0}
				{$pre_count_page = $controller->page}
			{elseif ($count_pages - $controller->page - 1) < floor($real_visible_pages / 2)}
				{$pre_count_page = $real_visible_pages - ($count_pages - $controller->page - 1) - 1}
			{else}
				{$pre_count_page = (round($real_visible_pages / 2) == $real_visible_pages / 2) ? floor($real_visible_pages / 2) - 1 : floor($real_visible_pages / 2)}
			{/if}

			{* Links after current *}
			{if 0 > $controller->page - (floor($real_visible_pages / 2) - 1)}
				{$post_count_page = $real_visible_pages - $controller->page - 1}
			{elseif ($count_pages - $controller->page - 1) < floor($real_visible_pages / 2)}
				{$post_count_page = $real_visible_pages - $pre_count_page - 1}
			{else}
				{$post_count_page = $real_visible_pages - $pre_count_page - 1}
			{/if}

			{if $controller->page + 1 == $count_pages}
				{$i = $controller->page - $real_visible_pages + 1}
			{elseif $controller->page - $pre_count_page > 0}
				{$i = $controller->page - $pre_count_page}
			{else}
				{$i = 0}
			{/if}

			<nav data-pagination class="paginations mt-3 mt-sm-0">
				<ul class="pagination justify-content-center">
					{showPagination limit=intval($controller->limit) page=intval($controller->page) pre_count_page=intval($pre_count_page) post_count_page=intval($post_count_page) i=intval($i) items_count=intval($controller->total) visible_pages=intval($real_visible_pages)}
				</ul>
			</nav>
			<button data-pagemore data-freplace="pre" class="btn btn-light btn-block mb-5 page-link_more">Показать еще</button>
		{/if}

		{$aShop_Groups = $controller->getShopGroups()}

		{if $controller->page && isset($aShop_Groups[$group]) && $aShop_Groups[$group]->description !=''}
			<div class="mt-3 mt-sm-0" data-freplace="pre">{$aShop_Groups[$group]->description}</div>
		{/if}

	</form>
{else}
	<h2>Нет товаров</h2>
{/if}