# Changelog

## 2026.12.26

### New Features

- Add a Troubleshooting section with live log viewing and ZIP download of Cache Dirs logs.
- Add a logging warning to alert users that log file sizes are not limited.
- Add diagnostics collection for configuration, versions, mounts, processes, memory statistics, and available logs.
- Save diagnostics archives to `/boot/logs/` and display their location for support requests.

### Fixes

- Restore the original VFS cache pressure when Cache Dirs stops unless changed externally.
- Correct directory scanner suspension and validate the mover process ID before suspending scanning.
- Correct CSV log headers and prevent duplicate headers after restarts.
- Improve shutdown handling, process termination, and lock file cleanup.
- Prevent race conditions when updating the scanner PID file.

### Improvements

- Standardize diagnostics collection between the GUI and command line (`cache_dirs -L`).
- Verify new diagnostics archives before removing previous archives.
- Exclude the system log from diagnostics to better protect user privacy.
- Simplify startup logging and report user share scanning and directory exclusions.
- Reduce CPU usage sampling and logging overhead.
- Update Help for logging, log retention, and automatic cache pressure restoration.
- Clean up script formatting, remove unused variables, and resolve ShellCheck errors and warnings.

### Changes

- Remove the Scan User Shares (`/mnt/user`) setting to reduce unnecessary directory scanning and CPU overhead.
- Retain optional user share scanning through the `-u` parameter in Advanced Options.
- Use comma-separated CSV log files with `YYYY-MM-DD` date formatting for improved spreadsheet compatibility.
- Update `cache_dirs` to version 2.3.5.

## 2026.12.21

### Fixes and Improvements

- Prevent pressing Enter in Settings input fields from inadvertently restoring default settings.
- Update the support URL to point to the dedicated Cache Dirs support thread on the Unraid Forums.

## 2026.12.18

### New Features

- Separate Array Folders to Cache and Pools to Cache settings.
- Cache eligible folders on selected pools, including newly created folders.
- Identify previously selected pools that are unavailable and allow their removal from the configuration.

### Fixes and Improvements

- Restore capitalization of pool names in the selection list and summary.
- Limit optional User Share scanning to selected array folders.
- Clarify memory limit units (KiB) in the help text.
- Update `cache_dirs` to version 2.3.4.

## 2026.11.21

### Fixes

- Detect array disk activity using kernel I/O counters, including on Unraid versions that no longer report `rdevLastIO`.
- Treat missing I/O samples as unknown so adaptive scanning does not assume the disks are idle.
- Preserve scan failure status and prevent incomplete scans from increasing the adaptive scan depth.
- Wait the configured maximum interval before retrying an incomplete scan at minimum or fixed depth.

## 2026.11.03

### Fixes
- Validate the plugin bundle before stopping cache_dirs or changing installed files.
- Report bundle extraction failures.
- Preserve the current plugin bundle when removing older bundles.
- Replace `at` scheduling with direct delayed startup.
- Wait for pending startup before stopping cache_dirs.
- Report shutdown failures.

## 2026.08.11 - UI Modernization

### Added
- Added a Folder Caching summary panel showing the current operating mode and key settings at a glance.
- Added status information showing whether Folder Caching is currently running.
- Added responsive page layout for improved usability on different screen sizes.

### Changed
- Completely refreshed the Folder Caching user interface with a cleaner, more modern layout.
- Simplified the settings page by reorganizing controls and reducing visual clutter.
- Rewrote all Help documentation using plain language with clearer descriptions and recommendations.
- Updated setting folders to cache and descriptions to be more intuitive and consistent.
- Improved guidance for Adaptive and Fixed scan modes.
- Improved explanations of scan depth, scan timeouts, memory usage, and performance-related settings.
- Simplified advanced configuration guidance while retaining access to all cache_dirs options.
- Improved the Folder Caching information section with a concise overview of how directory caching works.

### Removed
- Removed obsolete and unnecessary configuration options from the user interface.
- Removed redundant technical explanations in favor of practical configuration guidance.
- Removed unnecessary warning messages from the settings page.
