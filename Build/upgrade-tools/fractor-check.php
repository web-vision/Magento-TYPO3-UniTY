<?php

declare(strict_types=1);

/**
 * Reads the JSON report of a Fractor dry run from STDIN and fails only for files a rule would change.
 *
 * Fractor's TypoScript printer reformats every file it processes, so a dry run reports nearly every TypoScript
 * file of the project as changed. Those format-only diffs carry the pseudo rule "CodeFormatRule" and are
 * ignored here; `Build/Scripts/runTests.sh -s fractor -n` pipes its report through this script.
 */
$report = json_decode((string)stream_get_contents(STDIN), true);
if (!is_array($report)) {
    fwrite(STDERR, "Fractor did not report JSON.\n");
    exit(2);
}

$findings = 0;
foreach ($report['file_diffs'] ?? [] as $fileDiff) {
    $rules = array_diff($fileDiff['applied_rules'] ?? [], ['CodeFormatRule']);
    if ($rules === []) {
        continue;
    }
    $findings++;
    printf("%s\n  %s\n\n%s\n", $fileDiff['file'], implode("\n  ", $rules), $fileDiff['diff'] ?? '');
}
foreach ($report['errors'] ?? [] as $error) {
    $findings++;
    printf("ERROR %s: %s\n", $error['file'] ?? '', $error['message'] ?? '');
}

printf("%d file(s) with deprecations Fractor would change.\n", $findings);
exit($findings === 0 ? 0 : 1);
