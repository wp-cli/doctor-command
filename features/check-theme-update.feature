Feature: Check whether themes are up to date

  Scenario: Verify check description
    Given an empty directory

    When I run `wp doctor list --fields=name,description`
    Then STDOUT should be a table containing rows:
      | name                       | description                                                                    |
      | theme-update               | Warns when there are theme updates available.                                  |

  Scenario Outline: Report theme update status
    Given a WP install
    And a wp-content/themes/blocked/style.css file:
      """
      /*
      Theme Name: blocked
      Version: 1.0
      */
      """
    And a wp-content/themes/blocked/index.php file:
      """
      <?php
      """
    And a wp-content/themes/ready/style.css file:
      """
      /*
      Theme Name: ready
      Version: 1.0
      */
      """
    And a wp-content/themes/ready/index.php file:
      """
      <?php
      """
    And a wp-content/mu-plugins/update-fixture.php file:
      """
      <?php
      add_filter(
          'pre_site_transient_update_themes',
          function () {
              $response = array();
              if ( wp_validate_boolean( '<blocked>' ) ) {
                  $response['blocked'] = array(
                      'slug' => 'blocked',
                      'new_version' => '2.0',
                      'requires_php' => '99.0',
                      'package' => '',
                  );
              }
              if ( wp_validate_boolean( '<ready>' ) ) {
                  $response['ready'] = array(
                      'slug' => 'ready',
                      'new_version' => '2.0',
                      'package' => '',
                  );
              }
              return (object) array(
                  'last_checked' => time(),
                  'response' => $response,
                  'no_update' => array(),
                  'translations' => array(),
                  'checked' => array(),
              );
          }
      );
      """

    When I run `wp doctor check theme-update`
    Then STDOUT should be a table containing rows:
      | name          | status  | message |
      | theme-update | <status> | <message> |

    Examples:
      | blocked | ready | status | message |
      | false | false | success | Themes are up to date. |
      | false | true | warning | 1 theme has an update available. |
      | true | false | warning | Some theme updates cannot be installed. Run `wp theme list` to check their requirements. |
      | true | true | warning | 1 theme has an update available. Some theme updates cannot be installed. Run `wp theme list` to check their requirements. |
