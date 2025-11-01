<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Pagination extends CI_Pagination {

    public function __construct($params = array()) {
        parent::__construct($params);
    }

    /**
     * Initialize Preferences
     *
     * This method overrides the parent initialize to ensure cur_page is accurately
     * determined from the URI segment.
     *
     * @param   array   $params Initialization parameters
     * @return  CI_Pagination
     */
    public function initialize(array $params = array()) {
        // Let parent initialize all its properties from the config ($params).
        // This includes setting up $this->uri_segment, $this->use_page_numbers,
        // $this->per_page, $this->total_rows etc.
        // The parent will also make its own attempt to set $this->cur_page.
        parent::initialize($params);

        // Now, we will re-determine $this->cur_page based on the URI segment.
        // This ensures our value for cur_page is used, overriding the parent's
        // determination if it was incorrect (e.g., stuck on 1).
        // We rely on $this->uri_segment and $this->use_page_numbers being correctly
        // set by the parent::initialize() call above.

        $page_num_from_uri_segment = NULL;

        // Check if $this->uri_segment is set and is a positive integer
        if (isset($this->uri_segment) && (int)$this->uri_segment > 0) {
            $page_num_from_uri_segment = $this->CI->uri->segment($this->uri_segment);
        }

        if ($page_num_from_uri_segment !== NULL && ctype_digit((string)$page_num_from_uri_segment)) {
            $num = (int)$page_num_from_uri_segment;

            if (isset($this->use_page_numbers) && $this->use_page_numbers === TRUE) {
                // If using page numbers, the segment value is the page number.
                // It should be 1 or greater.
                $this->cur_page = ($num > 0) ? $num : 1;
            } else {
                // If not using page numbers, the segment value is an offset.
                // It should be 0 or greater.
                $this->cur_page = ($num >= 0) ? $num : 0;
            }
        } else {
            // The URI segment for the page number is missing or not a valid digit.
            // Default to page 1 if using page numbers, or offset 0 otherwise.
            if (isset($this->use_page_numbers) && $this->use_page_numbers === TRUE) {
                $this->cur_page = 1;
            } else {
                $this->cur_page = 0;
            }
        }

        // Ensure $this->cur_page is an integer after our logic.
        $this->cur_page = (int)$this->cur_page;

        return $this;
    }

    /**
     * Generate the pagination links
     *
     * @return  string
     */
    public function create_links() {
        // $this->cur_page should now be the correct integer page number due to our
        // overridden initialize() method.

        // Before calling parent::create_links(), ensure $this->cur_page is a string,
        // as the parent's ctype_digit() call expects a string.
        if ($this->cur_page === NULL) {
            // This case should ideally not be reached if initialize() worked.
            if (isset($this->use_page_numbers) && $this->use_page_numbers === TRUE) {
                $this->cur_page = '1'; // Default to string '1'
            } else {
                $this->cur_page = '0'; // Default to string '0'
            }
        } elseif (is_int($this->cur_page)) {
            $this->cur_page = (string)$this->cur_page; // Cast integer to string
        }
        // If $this->cur_page was already a string (and not NULL), it's passed as is.

        return parent::create_links();
    }
}