
<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/devtools/devtools" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<h2><i class="fa fa-code"></i> <span data-i18n="devtools.clienttab"></span></h2>

<div id="devtools-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
	<div id="devtools-view" class="row hide">
		<div class="col-md-4">
			<table class="table table-striped">
				<tr>
					<th data-i18n="devtools.xcode_version"></th>
					<td id="devtools-xcode_version"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.devtools_version"></th>
					<td id="devtools-devtools_version"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.cli_tools"></th>
					<td id="devtools-cli_tools"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.instruments_version"></th>
					<td id="devtools-instruments_version"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.dashcode_version"></th>
					<td id="devtools-dashcode_version"></td>
				</tr>	
				<tr>
					<th data-i18n="devtools.interface_builder_version"></th>
					<td id="devtools-interface_builder_version"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.devtools_path"></th>
					<td id="devtools-devtools_path"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.xquartz"></th>
					<td id="devtools-xquartz"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.macos_sdks"></th>
					<td id="devtools-macos_sdks"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.ios_sdks"></th>
					<td id="devtools-ios_sdks"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.ios_simulator_sdks"></th>
					<td id="devtools-ios_simulator_sdks"></td>
				</tr>
<!--
				<tr>
					<th data-i18n="devtools.ipados_sdks"></th>
					<td id="devtools-ipados_sdks"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.ipados_simulator_sdks"></th>
					<td id="devtools-ipados_simulator_sdks"></td>
				</tr>
-->
				<tr>
					<th data-i18n="devtools.tvos_sdks"></th>
					<td id="devtools-tvos_sdks"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.tvos_simulator_sdks"></th>
					<td id="devtools-tvos_simulator_sdks"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.watchos_sdks"></th>
					<td id="devtools-watchos_sdks"></td>
				</tr>
				<tr>
					<th data-i18n="devtools.watchos_simulator_sdks"></th>
					<td id="devtools-watchos_simulator_sdks"></td>
				</tr>
			</table>
		</div>
	</div>
<script>
$(document).on('appReady', function(e, lang) {

	// Show-menu badge: short version only ("27.2", not "27.2 (25400.63.5)").
	var shortDevtoolsVersion = function(raw) {
		var v = $.trim(raw == null ? '' : String(raw));
		if (!v) {
			return '';
		}
		var m = v.match(/^(\d+(?:\.\d+)*)\s*\(/);
		if (m) {
			return m[1];
		}
		m = v.match(/(\d+(?:\.\d+)+|\d+)/);
		return m ? m[1] : v;
	};

	// Get devtools data
	$.getJSON( appUrl + '/module/devtools/get_data/' + serialNumber, function( data ) {
		if( ! data.devtools_version && ! data.cli_tools && ! data.xcode_version && ! data.xquartz){
            $('#devtools-msg').text(i18n.t('no_data'));
            // Tab owns the badge (incl. empty) so Show-open cache cannot re-apply a stale version.
            $('#devtools-cnt')
                .empty()
                .hide()
                .removeClass('alert-success alert-warning alert-danger alert-info')
                .removeAttr('data-mr-badge-pending')
                .attr('data-mr-badge-from-tab', '1');
		} else {

            // Hide
            $('#devtools-msg').text('');
            $('#devtools-view').removeClass('hide');

            // Add data
            $('#devtools-cli_tools').text(data.cli_tools);
            $('#devtools-dashcode_version').text(data.dashcode_version);
            $('#devtools-devtools_path').text(data.devtools_path);
            $('#devtools-devtools_version').text(data.devtools_version);
            $('#devtools-instruments_version').text(data.instruments_version);
            $('#devtools-interface_builder_version').text(data.interface_builder_version);
            $('#devtools-macos_sdks').text(data.macos_sdks);
            $('#devtools-ios_sdks').text(data.ios_sdks);  
            $('#devtools-ios_simulator_sdks').text(data.ios_simulator_sdks);
            $('#devtools-ipados_sdks').text(data.ipados_sdks);  
            $('#devtools-ipados_simulator_sdks').text(data.ipados_simulator_sdks);
            $('#devtools-tvos_sdks').text(data.tvos_sdks);
            $('#devtools-tvos_simulator_sdks').text(data.tvos_simulator_sdks);
            $('#devtools-watchos_sdks').text(data.watchos_sdks);
            $('#devtools-watchos_simulator_sdks').text(data.watchos_simulator_sdks);
            $('#devtools-xcode_version').text(data.xcode_version);
            $('#devtools-xquartz').text(data.xquartz);

            var shortVer = shortDevtoolsVersion(data.xcode_version || data.devtools_version);
            var $badge = $('#devtools-cnt');
            $badge.removeClass('alert-success alert-warning alert-danger alert-info');
            if (shortVer) {
                $badge.text(shortVer).addClass('alert-info')
                    .attr('data-mr-badge-from-tab', '1')
                    .removeAttr('data-mr-badge-pending')
                    .css('display', '');
            } else {
                // Empty but still tab-owned — block stale Show-menu cache re-apply.
                $badge.empty().hide()
                    .removeAttr('data-mr-badge-pending')
                    .attr('data-mr-badge-from-tab', '1');
            }
		}
	}).fail(function() {
		$('#devtools-msg').text(i18n.t('error.loading'));
		// Fail ≠ no Xcode: show ? so transient errors don't wipe a good prefetch.
		$('#devtools-cnt')
			.text('?')
			.removeClass('alert-success alert-warning alert-danger alert-info')
			.addClass('alert-warning')
			.removeAttr('data-mr-badge-pending data-mr-badge-from-tab')
			
			.css('display', '');
	});
});

</script>
