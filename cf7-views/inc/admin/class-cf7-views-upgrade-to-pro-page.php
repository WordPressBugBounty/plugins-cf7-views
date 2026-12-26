<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CF7_Views_Upgrade_to_Pro_Page {

	/**
	 * Version of the page's CSS, JS and images, change it when they are edited.
	 */
	const ASSETS_VERSION = '3.3';

	private $hook = '';

	function __construct() {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	function add_page() {
		$this->hook = add_submenu_page(
			'edit.php?post_type=cf7-views',
			__( 'Get Pro', 'cf7-views' ),
			'<strong style="color: #FCB214;">' . esc_html__( 'Get Pro', 'cf7-views' ) . '</strong>',
			'manage_options',
			'cf7-views-get-pro',
			array( $this, 'upgrade_to_pro_page' )
		);
	}

	function enqueue_assets( $hook ) {
		if ( ! $this->hook || $hook !== $this->hook ) {
			return;
		}
		wp_enqueue_style( 'cf7-views-get-pro', CF7_VIEWS_URL . '/assets/css/get-pro.css', array( 'dashicons' ), self::ASSETS_VERSION );
		wp_enqueue_script( 'cf7-views-get-pro', CF7_VIEWS_URL . '/assets/js/get-pro.js', array(), self::ASSETS_VERSION, true );
	}

	/**
	 * Add campaign parameters to a link.
	 *
	 * @param string $url     Address.
	 * @param string $content Place of the link on the page, to compare which links are used.
	 * @return string
	 */
	private function link( $url, $content ) {
		return add_query_arg(
			array(
				'utm_source'   => 'wordpress-plugin-dashboard',
				'utm_medium'   => 'cf7-views-upgrade-page',
				'utm_campaign' => 'cf7-views-lite-version',
				'utm_content'  => $content,
			),
			$url
		);
	}

	private function pricing_link( $content ) {
		return $this->link( 'https://cf7views.com/pricing/', $content );
	}

	/**
	 * Plans, from the smallest to the largest. Each one includes the features of the plans before it.
	 */
	private function get_plans() {
		return array(
			1 => __( 'Personal', 'cf7-views' ),
			2 => __( 'Professional', 'cf7-views' ),
			3 => __( 'Developer', 'cf7-views' ),
		);
	}

	private function get_goals() {
		$demo = 'https://demo.cf7views.com/';

		return array(
			'directory'    => array(
				'title' => __( 'Build a searchable directory', 'cf7-views' ),
				'text'  => __( 'Show entries as cards with a search form, and give each one its own profile page. Good for members, staff, businesses and listings.', 'cf7-views' ),
				'alt'   => __( 'Member directory with photos and a search form', 'cf7-views' ),
				'plan'  => 2,
				'demo'  => $demo . 'views-demos/member-directory/',
			),
			'edit'         => array(
				'title' => __( 'Let people update their own entry', 'cf7-views' ),
				'text'  => __( 'Logged-in users click a value in the View and change it. Everyone else can get a secure link in the email your form sends, with no account needed.', 'cf7-views' ),
				'alt'   => __( 'Table of orders with a dropdown open to change the status of one order', 'cf7-views' ),
				'plan'  => 3,
				'demo'  => $demo . 'inline-edit-entries/',
			),
			'live-filters' => array(
				'title' => __( 'Let visitors filter entries', 'cf7-views' ),
				'text'  => __( 'Put checkboxes, dropdowns, range sliders and dates beside your entries. Results update as visitors change them, without reloading the page.', 'cf7-views' ),
				'alt'   => __( 'Rental listings filtered by property type, rent and bedrooms', 'cf7-views' ),
				'plan'  => 2,
				'demo'  => $demo . 'views-demos/live-filters/',
			),
			'calendar'     => array(
				'title' => __( 'Show entries on a calendar', 'cf7-views' ),
				'text'  => __( 'Any form with a date field can fill a month, week, day or list calendar. Use it for events, class schedules, bookings or staff leave.', 'cf7-views' ),
				'alt'   => __( 'Monthly calendar with events in different colors', 'cf7-views' ),
				'plan'  => 3,
				'demo'  => $demo . 'views-demos/event-calendar/',
			),
			'bulk-actions' => array(
				'title' => __( 'Process many entries at once', 'cf7-views' ),
				'text'  => __( 'Your team selects entries on the page and edits, approves or deletes them together, without opening the WordPress admin.', 'cf7-views' ),
				'alt'   => __( 'Table of orders with several rows selected and a button to edit them', 'cf7-views' ),
				'plan'  => 3,
				'demo'  => $demo . 'views-demos/bulk-editing/',
			),
			'datatable'    => array(
				'title' => __( 'Export entries to Excel, CSV or PDF', 'cf7-views' ),
				'text'  => __( 'DataTables sort and search instantly, and add buttons to print, copy or download the entries on the page.', 'cf7-views' ),
				'alt'   => __( 'Student table with copy, CSV, Excel, PDF and print buttons', 'cf7-views' ),
				'plan'  => 3,
				'demo'  => $demo . 'views-demos/student-roster/',
			),
		);
	}

	/**
	 * Features of the plan finder: name, smallest plan which includes it, its documentation or demo (if any), and if it is new.
	 */
	private function get_features() {
		$docs = 'https://cf7views.com/docs/';
		$demo = 'https://demo.cf7views.com/';

		return array(
			'list-view'    => array( __( 'List View with cards in columns', 'cf7-views' ), 1, $docs . 'how-to-create-list-view-of-contact-form-7-entries/' ),
			'search-form'  => array( __( 'Search form', 'cf7-views' ), 1, $docs . 'how-to-add-search-form-to-contact-form-7-entries/' ),
			'filter-sort'  => array( __( 'Filter and sort by any field', 'cf7-views' ), 1, $docs . 'how-to-filter-contact-form-7-entries-by-field-value/' ),
			'own-entries'  => array( __( 'Show users only their own entries', 'cf7-views' ), 1, $docs . 'how-to-display-only-user-submitted-entries-in-contact-form-7/' ),
			'themes'       => array( __( 'Table and card themes', 'cf7-views' ), 1, $demo . 'table-view/' ),
			'live-filters' => array( __( 'Live Filters', 'cf7-views' ), 2, $docs . 'how-to-add-live-filters-to-contact-form-7-entries/', true ),
			'approve'      => array( __( 'Approve entries before they show, one by one or in bulk', 'cf7-views' ), 2, $docs . 'how-to-show-only-approved-contact-form-7-entries/' ),
			'single-entry' => array( __( 'A detail page for each entry', 'cf7-views' ), 2, $docs . 'how-to-display-contact-form-7-entry-details-on-a-single-page/' ),
			'calculations' => array( __( 'Totals and averages', 'cf7-views' ), 2, $docs . 'how-to-display-contact-form7-field-calculations-in-table-footer/' ),
			'edit'         => array( __( 'Edit entries from your site', 'cf7-views' ), 3, $docs . 'how-to-setup-inline-edit-addon-for-cf7-views/' ),
			'magic-links'  => array( __( 'Magic Links to edit without an account', 'cf7-views' ), 3, $docs . 'contact-form-7-magic-links-edit-entries-without-login/', true ),
			'bulk-edit'    => array( __( 'Bulk edit', 'cf7-views' ), 3, $docs . 'how-to-bulk-edit-contact-form-7-entries-from-frontend/', true ),
			'delete'       => array( __( 'Delete entries from your site, one by one or in bulk', 'cf7-views' ), 3, $docs . 'how-to-delete-contact-form-7-entries-from-frontend/' ),
			'calendar'     => array( __( 'Calendar View', 'cf7-views' ), 3, $docs . 'how-to-create-calendar-view-of-contact-form-7-entries/', true ),
			'datatable'    => array( __( 'DataTables with Excel, CSV and PDF export', 'cf7-views' ), 3, $docs . 'how-to-create-a-datatable-view-of-contact-form-7-entries-in-frontend/' ),
		);
	}

	function upgrade_to_pro_page() {
		$plans  = $this->get_plans();
		$goals  = $this->get_goals();
		$images = CF7_VIEWS_URL . '/assets/images/';
		?>
		<div class="wrap cf7v-pro">
			<header class="cf7v-pro-header">
				<img src="<?php echo esc_url( $images . 'logo.png' ); ?>" alt="CF7 Views" width="186" height="40">
				<a class="cf7v-pro-button" href="<?php echo esc_url( $this->pricing_link( 'header' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See plans and pricing', 'cf7-views' ); ?></a>
			</header>
			<hr class="wp-header-end">

			<h1><?php esc_html_e( 'What should people do with your Contact Form 7 entries?', 'cf7-views' ); ?></h1>
			<p class="cf7v-pro-lead"><?php esc_html_e( 'The free version shows entries in a table. Pro lets people search, edit, approve and export them too. Pick a goal to see how it looks.', 'cf7-views' ); ?></p>

			<div class="cf7v-pro-goals">
				<div class="cf7v-pro-tabs" role="tablist" aria-orientation="vertical" aria-label="<?php esc_attr_e( 'Goals', 'cf7-views' ); ?>">
					<?php foreach ( $goals as $id => $goal ) : ?>
						<button type="button" role="tab" id="cf7v-tab-<?php echo esc_attr( $id ); ?>" aria-controls="cf7v-goal-<?php echo esc_attr( $id ); ?>" aria-selected="<?php echo 'directory' === $id ? 'true' : 'false'; ?>"<?php echo 'directory' === $id ? '' : ' tabindex="-1"'; ?>><?php echo esc_html( $goal['title'] ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php foreach ( $goals as $id => $goal ) : ?>
					<div class="cf7v-pro-goal" role="tabpanel" id="cf7v-goal-<?php echo esc_attr( $id ); ?>" aria-labelledby="cf7v-tab-<?php echo esc_attr( $id ); ?>"<?php echo 'directory' === $id ? '' : ' hidden'; ?>>
						<img src="<?php echo esc_url( $images . 'get-pro/' . $id . '.webp?ver=' . self::ASSETS_VERSION ); ?>" alt="<?php echo esc_attr( $goal['alt'] ); ?>" loading="lazy">
						<div class="cf7v-pro-goal-text">
							<p><?php echo esc_html( $goal['text'] ); ?></p>
							<div class="cf7v-pro-goal-actions">
								<a class="cf7v-pro-button" href="<?php echo esc_url( $this->pricing_link( 'goal-' . $id ) ); ?>" target="_blank" rel="noopener">
									<?php
									/* translators: %s - Plan name. */
									echo esc_html( sprintf( __( 'Get the %s plan', 'cf7-views' ), $plans[ $goal['plan'] ] ) );
									?>
								</a>
								<a class="cf7v-pro-button is-secondary" href="<?php echo esc_url( $this->link( $goal['demo'], 'demo-' . $id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Try the live demo', 'cf7-views' ); ?></a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<section class="cf7v-pro-finder">
				<h2><?php esc_html_e( 'Find the plan you need', 'cf7-views' ); ?></h2>
				<p><?php esc_html_e( 'Tick the features you want. We will point you to the smallest plan that has them all.', 'cf7-views' ); ?></p>
				<div>
				<table>
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Feature', 'cf7-views' ); ?></th>
							<?php foreach ( $plans as $level => $plan ) : ?>
								<th scope="col" data-plan="<?php echo esc_attr( $level ); ?>"><?php echo esc_html( $plan ); ?></th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $this->get_features() as $id => $feature ) : ?>
							<tr>
								<th scope="row">
									<label><input type="checkbox" value="<?php echo esc_attr( $feature[1] ); ?>" autocomplete="off"> <?php echo esc_html( $feature[0] ); ?></label>
									<?php if ( ! empty( $feature[3] ) ) : ?>
										<span class="cf7v-pro-new"><?php esc_html_e( 'New', 'cf7-views' ); ?></span>
									<?php endif; ?>
									<?php if ( $feature[2] ) : ?>
										<?php /* translators: %s - Feature name. */ ?>
										<a href="<?php echo esc_url( $this->link( $feature[2], 'learn-' . $id ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( 'Learn more about: %s', 'cf7-views' ), $feature[0] ) ); ?>"><?php esc_html_e( 'Learn more', 'cf7-views' ); ?></a>
									<?php endif; ?>
								</th>
								<?php foreach ( $plans as $level => $plan ) : ?>
									<td data-plan="<?php echo esc_attr( $level ); ?>">
										<?php if ( $level >= $feature[1] ) : ?>
											<span class="dashicons dashicons-yes" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Included', 'cf7-views' ); ?></span>
										<?php else : ?>
											<span class="screen-reader-text"><?php esc_html_e( 'Not included', 'cf7-views' ); ?></span>
										<?php endif; ?>
									</td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<div class="cf7v-pro-result">
					<p aria-live="polite"
						<?php /* translators: %s - Plan name. */ ?>
						data-result="<?php esc_attr_e( 'The %s plan has everything you ticked.', 'cf7-views' ); ?>"
						data-empty="<?php esc_attr_e( 'Not sure yet? The Developer plan has every feature above.', 'cf7-views' ); ?>"><?php esc_html_e( 'Not sure yet? The Developer plan has every feature above.', 'cf7-views' ); ?></p>
					<?php foreach ( $plans as $level => $plan ) : ?>
						<a class="cf7v-pro-button" data-plan="<?php echo esc_attr( $level ); ?>" data-name="<?php echo esc_attr( $plan ); ?>" href="<?php echo esc_url( $this->pricing_link( 'finder-' . $level ) ); ?>" target="_blank" rel="noopener"<?php echo 3 === $level ? '' : ' hidden'; ?>>
							<?php
							/* translators: %s - Plan name. */
							echo esc_html( sprintf( __( 'Get the %s plan', 'cf7-views' ), $plan ) );
							?>
						</a>
					<?php endforeach; ?>
				</div>
				</div>
			</section>

			<div class="cf7v-pro-more">
				<section>
					<h2><?php esc_html_e( 'Before you upgrade', 'cf7-views' ); ?></h2>
					<details open>
						<summary><?php esc_html_e( 'Will I lose the Views I already made?', 'cf7-views' ); ?></summary>
						<p><?php esc_html_e( 'No. Pro uses the same Views and shortcodes, so they stay on your pages. When Pro is active it takes over from the free version, which you can then deactivate.', 'cf7-views' ); ?></p>
					</details>
					<details>
						<summary><?php esc_html_e( 'What happens to the Entries (Beta) screen?', 'cf7-views' ); ?></summary>
						<p><?php esc_html_e( 'It is only in the free version. The entries your Views show are saved by Flamingo, so they are not affected. Export anything you need from Entries (Beta) before you switch.', 'cf7-views' ); ?></p>
					</details>
					<details>
						<summary><?php esc_html_e( 'Which plugins do I need?', 'cf7-views' ); ?></summary>
						<p><?php esc_html_e( 'The free Contact Form 7 and Flamingo plugins, the same as now.', 'cf7-views' ); ?></p>
					</details>
					<details>
						<summary><?php esc_html_e( 'What if it does not work on my site?', 'cf7-views' ); ?></summary>
						<p>
							<?php esc_html_e( 'If a listed feature does not work and our support cannot fix it, you get a refund. Contact us within 7 days of your purchase.', 'cf7-views' ); ?>
							<a href="<?php echo esc_url( $this->link( 'https://cf7views.com/cancellation-refund-policy/', 'refund-policy' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read the refund policy', 'cf7-views' ); ?></a>
						</p>
					</details>
					<details>
						<summary><?php esc_html_e( 'Can I start small and change plan later?', 'cf7-views' ); ?></summary>
						<p><?php esc_html_e( 'Yes. You can upgrade your license at any time from your account.', 'cf7-views' ); ?></p>
					</details>
					<p>
						<a href="<?php echo esc_url( $this->link( 'https://cf7views.com/contact/', 'question' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask us a question', 'cf7-views' ); ?></a>
					</p>
				</section>
				<section>
					<h2><?php esc_html_e( 'From our customers', 'cf7-views' ); ?></h2>
					<blockquote>
						<p>Easy to use and great UI.</p>
						<cite>Jasvir, WordPress.org</cite>
					</blockquote>
					<p>
						<a href="https://wordpress.org/support/plugin/cf7-views/reviews/" target="_blank" rel="noopener"><?php esc_html_e( 'Read all reviews on WordPress.org', 'cf7-views' ); ?></a>
					</p>
				</section>
			</div>
		</div>
		<?php
	}
}
new CF7_Views_Upgrade_to_Pro_Page();
