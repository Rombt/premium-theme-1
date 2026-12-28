<?php
/**
 * Template Name: Page Templates.
 *
 * @package rmbt
 */

get_header(); 
?>

<main>

	<?php
	$arr_dirs = scandir( __DIR__, SCANDIR_SORT_DESCENDING );

	$number_active_tab = 2;
	$templates_types   = array();
	foreach ( $arr_dirs as $dir ) {
		if ( '.' !== $dir && '..' !== $dir && is_dir( __DIR__ . DIRECTORY_SEPARATOR . $dir ) ) {
			$templates_types[ $dir ] = array();
			$arr_sub_dirs            = scandir( __DIR__ . DIRECTORY_SEPARATOR . $dir );
			foreach ( $arr_sub_dirs as $sub_dir ) {
				if ( is_dir( __DIR__ . DIRECTORY_SEPARATOR . $dir . DIRECTORY_SEPARATOR . $sub_dir ) ) {
					if ( file_exists( __DIR__ . DIRECTORY_SEPARATOR . $dir . DIRECTORY_SEPARATOR . $sub_dir . DIRECTORY_SEPARATOR . $sub_dir . '.php' ) ) {
						$templates_types[ $dir ][] = $sub_dir;
					}
				}
			}
		}
	}
	?>
	<div class="wrapper-section templates-page-wrapper-section">
		<div class="rmbt-full-width rmbt-templates-page-full-width">
		<section class="rmbt-container rmbt-templates-page">
			<div class="rmbt-templates-page__row">
				<div class="tabs rmbt-templates-page-tabs">
					<nav data-tabs-titles class="tabs__nav rmbt-templates-page-tabs__nav">
						<?php
								$i = 0;
						foreach ( $templates_types as $template_type_name => $template_type_value ) :
							?>
							<?php if ( $i === $number_active_tab ) : ?>
						<button type="button" class="tabs__title tabs__title-active"
							data-tab="<?php echo esc_html( $template_type_name ); ?>"><?php echo esc_html( $template_type_name ); ?>
						</button>
						<?php else : ?>
						<button type="button" class="tabs__title"
							data-tab="<?php echo esc_html( $template_type_name ); ?>"><?php echo esc_html( $template_type_name ); ?></button>
						<?php endif ?>
							<?php ++$i; ?>
						<?php endforeach ?>
					</nav>

					<div class="tabs__content rmbt-templates-page-tabs__content">
						<?php
							$i = 0;
						foreach ( $templates_types as $template_type => $arr_templates ) {
							if ( $i === $number_active_tab ) {
								?>
								<div class="tabs__body tabs__body-active" data-tab-name="<?php echo esc_html( $template_type ); ?>">
							<?php } else { ?>
							<div class="tabs__body" data-tab-name="<?php echo esc_html( $template_type ); ?>">
								<?php } ?>

								<?php foreach ( $arr_templates as $template ) : ?>
									<?php
									$base_rel_path = trim( (string) RMBT_DIR_TEMPLATE_PARTS, '/\\' )
									. '/templates/'
									. trim( (string) $template_type, '/\\' )
									. '/' . $template . '/' . $template;

									$slug      = $base_rel_path;
									$file_path = get_template_directory() . '/' . $base_rel_path . '.php';
									$file_path = wp_normalize_path( $file_path );

									$arr_args = array();
									if ( is_readable( $file_path ) ) {
										$content = file_get_contents( $file_path );
										if ( false !== $content && preg_match_all( '/\$args\[\s*[\'"]([^\'"]+)[\'"]\s*\]/', $content, $results ) ) {
											foreach ( array_unique( $results[1] ) as $arg_key ) {
												$arr_args[ $arg_key ] = '';
											}
										}
									}

									$specifier = '';
									$pos       = strpos( $template, '-' );
									if ( false !== $pos ) {
										$specifier = substr( $template, $pos + 1 );
									}

									$name = '' !== $specifier ? $specifier : null;

									$snippet_args = array(
										"'" . esc_js( $slug ) . "'",
										null !== $name ? "'" . esc_js( $name ) . "'" : 'null',
									);
									if ( ! empty( $arr_args ) ) {
										$pairs = array();
										foreach ( array_keys( $arr_args ) as $k ) {
											$pairs[] = "'" . esc_js( $k ) . "' => ' '";
										}
										$snippet_args[] = '[' . implode( ', ', $pairs ) . ']';
									}
									$str_get_template_part = 'get_template_part(' . implode( ', ', $snippet_args ) . ');';
									?>

									<?php if ( 'components' === $template_type ) : ?>
									<div class="rmbt-container templates-page-components">
										<h2><?php echo esc_html( $template ); ?></h2>
										<div class="get-template-part">
											<p class="text-to-copy"><?php echo esc_html( $str_get_template_part ); ?></p>
											<button class="copy-button" type="button">copy</button>
										</div>
										<div class="templates-page-components__body">
																<?php get_template_part( $slug, $name, $arr_args ); ?>
										</div>
									</div>
								<?php else : ?>
									<div class="rmbt-container templates-page-section-title">
										<h2><?php echo esc_html( $template ); ?></h2>
										<div class="get-template-part">
											<p class="text-to-copy"><?php echo esc_html( $str_get_template_part ); ?></p>
											<button class="copy-button" type="button">copy</button>
										</div>
									</div>
									<?php get_template_part( $slug, $name, $arr_args ); ?>
								<?php endif; ?>
							<?php endforeach; ?>

							</div>
								<?php
								++$i;
						}
						?>
					</div>
					</div>
				</div>

			</div>
		</section>
		</div>
	</div>


	<script>
	const nl_getTemplatePart = document.querySelectorAll('.get-template-part')

	nl_getTemplatePart.forEach(getTemplatePart => {

		getTemplatePart.querySelector('.copy-button').addEventListener('click', function(e) {
		const text = getTemplatePart.querySelector('.text-to-copy').innerText;
		navigator.clipboard?.writeText(text).then(() => {
			e.target.classList.add('success-to-copy');
			e.target.innerText = 'copied';
			setTimeout(() => {
				e.target.classList.remove('success-to-copy');
				e.target.innerText = 'Copy';
			}, 2000);
		}).catch(err => {
			e.target.classList.add('error-to-copy');
			e.target.innerText = 'error';
		});
		});
	})
	</script>

</main>


<?php
get_footer();
