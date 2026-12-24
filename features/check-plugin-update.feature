Feature: Check whether plugins are up to date

  Scenario: Verify check description
    Given an empty directory

    When I run `wp doctor list --fields=name,description`
    Then STDOUT should be a table containing rows:
      | name                       | description                                                                    |
      | plugin-update              | Warns when there are plugin updates available.                                 |

  Scenario Outline: Report plugin update status
    Given a WP install
    And a wp-content/plugins/blocked.php file:
      """
      <?php
      /*
      Plugin Name: blocked
      Version: 1.0
      */
      """
    And a wp-content/plugins/ready.php file:
      """
      <?php
      /*
      Plugin Name: ready
      Version: 1.0
      */
      """
    And a wp-content/mu-plugins/update-fixture.php file:
      """
      <?php
      add_filter(
          'pre_site_transient_update_plugins',
          function () {
              $response = array();
              if ( wp_validate_boolean( '<blocked>' ) ) {
                  $response['blocked.php'] = (object) array(
                      'slug' => 'blocked',
                      'new_version' => '2.0',
                      'requires_php' => '99.0',
                      'package' => '',
                  );
              }
              if ( wp_validate_boolean( '<ready>' ) ) {
                  $response['ready.php'] = (object) array(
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

    When I run `wp doctor check plugin-update`
    Then STDOUT should be a table containing rows:
      | name          | status  | message |
      | plugin-update | <status> | <message> |

    Examples:
      | blocked | ready | status | message |
      | false | false | success | Plugins are up to date. |
      | false | true | warning | 1 plugin has an update available. |
      | true | false | warning | Some plugin updates cannot be installed. Run `wp plugin list` to check their requirements. |
      | true | true | warning | 1 plugin has an update available. Some plugin updates cannot be installed. Run `wp plugin list` to check their requirements. |
